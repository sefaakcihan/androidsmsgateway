package com.smsportal.gateway.ui

import android.Manifest
import android.content.Intent
import android.content.pm.PackageManager
import android.net.Uri
import android.os.Build
import android.os.Bundle
import android.os.PowerManager
import android.provider.Settings
import android.widget.TextView
import android.widget.Toast
import androidx.activity.ComponentActivity
import androidx.activity.result.contract.ActivityResultContracts
import androidx.lifecycle.lifecycleScope
import com.google.android.material.button.MaterialButton
import com.journeyapps.barcodescanner.ScanContract
import com.journeyapps.barcodescanner.ScanOptions
import com.smsportal.gateway.R
import com.smsportal.gateway.data.AppPreferences
import com.smsportal.gateway.network.GatewayApi
import com.smsportal.gateway.service.SmsGatewayService
import kotlinx.coroutines.launch
import org.json.JSONObject

class MainActivity : ComponentActivity() {
    private lateinit var preferences: AppPreferences
    private lateinit var api: GatewayApi
    private lateinit var serverUrlText: TextView
    private lateinit var statusText: TextView
    private lateinit var pairingCodeText: TextView
    private lateinit var deviceTokenText: TextView
    private lateinit var lastSyncText: TextView
    private lateinit var serviceToggleButton: MaterialButton

    private val permissionLauncher = registerForActivityResult(
        ActivityResultContracts.RequestMultiplePermissions()
    ) { permissions ->
        if (permissions.values.all { it }) {
            ensureBackgroundRuntime(showStatus = true)
        } else {
            renderState("Durum: gerekli izinler bekleniyor")
        }
    }

    private val cameraPermissionLauncher = registerForActivityResult(
        ActivityResultContracts.RequestPermission()
    ) { granted ->
        if (granted) {
            launchQrScanner()
        } else {
            renderState("Durum: kamera izni gerekli")
        }
    }

    private val qrScanLauncher = registerForActivityResult(ScanContract()) { result ->
        val raw = result.contents?.trim().orEmpty()
        if (raw.isBlank()) {
            renderState("Durum: QR tarama iptal edildi")
            return@registerForActivityResult
        }

        val pairToken = extractPairToken(raw)
        if (pairToken.isNullOrBlank()) {
            renderState("Durum: gecersiz QR kodu")
            return@registerForActivityResult
        }

        pairWithQrToken(pairToken)
    }

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        setContentView(R.layout.activity_main)

        preferences = AppPreferences(this)
        api = GatewayApi(preferences)

        serverUrlText = findViewById(R.id.serverUrlText)
        statusText = findViewById(R.id.statusText)
        pairingCodeText = findViewById(R.id.pairingCodeText)
        deviceTokenText = findViewById(R.id.deviceTokenText)
        lastSyncText = findViewById(R.id.lastSyncText)
        serviceToggleButton = findViewById(R.id.toggleServiceButton)

        serverUrlText.text = preferences.baseUrl
        renderState()

        findViewById<MaterialButton>(R.id.scanQrButton).setOnClickListener {
            startQrFlow()
        }

        findViewById<MaterialButton>(R.id.registerButton).setOnClickListener {
            registerDevice()
        }

        serviceToggleButton.setOnClickListener { toggleServiceState() }

        findViewById<MaterialButton>(R.id.batterySettingsButton).setOnClickListener {
            requestBatteryOptimizationExemptionIfNeeded(force = true)
        }

        requestPermissionsIfNeeded()
        requestBatteryOptimizationExemptionIfNeeded()
        registerDevice()
        ensureBackgroundRuntime()
    }

    override fun onResume() {
        super.onResume()
        renderState()
        ensureBackgroundRuntime()
    }

    private fun registerDevice() {
        lifecycleScope.launch {
            statusText.text = "Durum: cihaz kaydi yapiliyor"

            runCatching {
                api.registerDevice(
                    deviceUuid = preferences.deviceUuid,
                    deviceName = "${Build.MANUFACTURER} ${Build.MODEL}",
                    brand = Build.BRAND,
                    model = Build.MODEL,
                    androidVersion = Build.VERSION.RELEASE ?: "unknown",
                    appVersion = packageManager.getPackageInfo(packageName, 0).versionName ?: "1.0.0",
                    phoneNumber = ""
                )
            }.onSuccess { result ->
                preferences.deviceToken = result.token
                preferences.pairingCode = result.pairingCode
                renderState("Durum: cihaz kayitli ve hazir")
                ensureBackgroundRuntime()
            }.onFailure { exception ->
                renderState("Durum: kayit hatasi - ${exception.message}")
            }
        }
    }

    private fun startQrFlow() {
        if (checkSelfPermission(Manifest.permission.CAMERA) == PackageManager.PERMISSION_GRANTED) {
            launchQrScanner()
        } else {
            cameraPermissionLauncher.launch(Manifest.permission.CAMERA)
        }
    }

    private fun launchQrScanner() {
        val options = ScanOptions().apply {
            setPrompt("QR kodu okutun")
            setBeepEnabled(true)
            setOrientationLocked(true)
            setCaptureActivity(PortraitCaptureActivity::class.java)
            setDesiredBarcodeFormats(ScanOptions.QR_CODE)
        }
        qrScanLauncher.launch(options)
    }

    private fun pairWithQrToken(pairToken: String) {
        lifecycleScope.launch {
            statusText.text = "Durum: QR ile baglaniyor"

            runCatching {
                val deviceToken = ensureDeviceToken()
                api.pairDeviceByQr(deviceToken, pairToken)
            }.onSuccess { result ->
                if (!result.pairingCode.isNullOrBlank()) {
                    preferences.pairingCode = result.pairingCode
                }
                Toast.makeText(this@MainActivity, getString(R.string.qr_connected_success), Toast.LENGTH_SHORT).show()
                renderState("Durum: ${getString(R.string.qr_connected_success)}")
                ensureBackgroundRuntime()
            }.onFailure { exception ->
                renderState("Durum: QR baglama hatasi - ${exception.message}")
            }
        }
    }

    private fun toggleServiceState() {
        if (preferences.serviceEnabled) {
            lifecycleScope.launch {
                reportOfflineOnce()
                SmsGatewayService.stop(this@MainActivity)
                renderState("Durum: arka plan servisi durduruldu")
            }
            return
        }

        requestPermissionsIfNeeded()
        requestBatteryOptimizationExemptionIfNeeded(force = true)
        SmsGatewayService.start(this)
        renderState("Durum: arka plan servisi baslatildi")
    }

    private fun updateServiceToggleButton() {
        if (!::serviceToggleButton.isInitialized) {
            return
        }

        val isRunning = preferences.serviceEnabled
        serviceToggleButton.text = getString(
            if (isRunning) R.string.service_toggle_stop else R.string.service_toggle_start
        )
    }

    private suspend fun ensureDeviceToken(): String {
        preferences.deviceToken?.takeIf { it.isNotBlank() }?.let { return it }

        val registration = api.registerDevice(
            deviceUuid = preferences.deviceUuid,
            deviceName = "${Build.MANUFACTURER} ${Build.MODEL}",
            brand = Build.BRAND,
            model = Build.MODEL,
            androidVersion = Build.VERSION.RELEASE ?: "unknown",
            appVersion = packageManager.getPackageInfo(packageName, 0).versionName ?: "1.0.0",
            phoneNumber = ""
        )

        preferences.deviceToken = registration.token
        preferences.pairingCode = registration.pairingCode
        return registration.token
    }

    private suspend fun reportOfflineOnce() {
        val token = preferences.deviceToken?.takeIf { it.isNotBlank() } ?: return
        runCatching {
            api.sendHeartbeat(
                token = token,
                batteryLevel = 0,
                signalStrength = "unknown",
                networkType = "unknown",
                status = "offline"
            )
        }
    }

    private fun extractPairToken(raw: String): String? {
        val text = raw.trim()
        if (text.isBlank()) {
            return null
        }

        val prefix = "SMSPORTAL_PAIR:"
        if (text.startsWith(prefix, ignoreCase = true)) {
            return text.substring(prefix.length).trim().takeIf { it.isNotBlank() }
        }

        if (text.startsWith("http://", true) || text.startsWith("https://", true)) {
            val uri = Uri.parse(text)
            val urlToken = uri.getQueryParameter("pair_token") ?: uri.getQueryParameter("token")
            if (!urlToken.isNullOrBlank()) {
                return urlToken.trim()
            }
        }

        if (text.startsWith("{") && text.endsWith("}")) {
            val jsonToken = runCatching {
                val json = JSONObject(text)
                json.optString("pair_token").ifBlank { json.optString("token") }
            }.getOrNull()
            if (!jsonToken.isNullOrBlank()) {
                return jsonToken.trim()
            }
        }

        if (text.matches(Regex("^[A-Za-z0-9_-]{24,}$"))) {
            return text
        }

        return null
    }

    private fun requestPermissionsIfNeeded() {
        val permissions = mutableListOf(
            Manifest.permission.SEND_SMS,
            Manifest.permission.READ_PHONE_STATE
        )

        if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.TIRAMISU) {
            permissions += Manifest.permission.POST_NOTIFICATIONS
        }

        val missingPermissions = permissions.filter {
            checkSelfPermission(it) != PackageManager.PERMISSION_GRANTED
        }

        if (missingPermissions.isNotEmpty()) {
            permissionLauncher.launch(missingPermissions.toTypedArray())
        }
    }

    private fun hasRequiredPermissions(): Boolean {
        val required = mutableListOf(
            Manifest.permission.SEND_SMS,
            Manifest.permission.READ_PHONE_STATE
        )

        if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.TIRAMISU) {
            required += Manifest.permission.POST_NOTIFICATIONS
        }

        return required.all { checkSelfPermission(it) == PackageManager.PERMISSION_GRANTED }
    }

    private fun ensureBackgroundRuntime(showStatus: Boolean = false) {
        if (!preferences.serviceEnabled) {
            return
        }

        if (!hasRequiredPermissions()) {
            if (showStatus) {
                renderState("Durum: servis icin izinler bekleniyor")
            }
            return
        }

        requestBatteryOptimizationExemptionIfNeeded()
        SmsGatewayService.start(this)

        if (showStatus) {
            renderState("Durum: arka plan servisi otomatik aktif")
        }
    }

    private fun requestBatteryOptimizationExemptionIfNeeded(force: Boolean = false) {
        if (Build.VERSION.SDK_INT < Build.VERSION_CODES.M) {
            return
        }

        val powerManager = getSystemService(POWER_SERVICE) as PowerManager
        if (powerManager.isIgnoringBatteryOptimizations(packageName)) {
            return
        }

        if (!force && preferences.batteryOptimizationPrompted) {
            return
        }

        preferences.batteryOptimizationPrompted = true

        val intent = Intent(Settings.ACTION_REQUEST_IGNORE_BATTERY_OPTIMIZATIONS)
            .setData(Uri.parse("package:$packageName"))

        runCatching { startActivity(intent) }.onFailure {
            startActivity(Intent(Settings.ACTION_IGNORE_BATTERY_OPTIMIZATION_SETTINGS))
        }
    }

    private fun renderState(status: String? = null) {
        statusText.text = status
            ?: if (preferences.serviceEnabled) "Durum: arka plan servisi acik" else "Durum: servis durduruldu"
        pairingCodeText.text = "Eslestirme Kodu: ${preferences.pairingCode ?: "-"}"
        deviceTokenText.text = "Token: ${if (preferences.deviceToken.isNullOrBlank()) "yok" else "kayitli"}"
        lastSyncText.text = "Son senkron: ${preferences.lastSyncAt ?: "-"}"
        updateServiceToggleButton()
    }
}
