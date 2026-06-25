package com.smsportal.gateway.service

import android.app.AlarmManager
import android.app.Notification
import android.app.NotificationChannel
import android.app.NotificationManager
import android.app.PendingIntent
import android.app.Service
import android.content.Context
import android.content.Intent
import android.net.ConnectivityManager
import android.net.NetworkCapabilities
import android.os.BatteryManager
import android.os.Build
import android.os.IBinder
import android.os.SystemClock
import android.telephony.TelephonyManager
import androidx.core.app.NotificationCompat
import com.smsportal.gateway.R
import com.smsportal.gateway.data.AppPreferences
import com.smsportal.gateway.network.GatewayApi
import kotlinx.coroutines.CoroutineScope
import kotlinx.coroutines.Dispatchers
import kotlinx.coroutines.Job
import kotlinx.coroutines.SupervisorJob
import kotlinx.coroutines.cancel
import kotlinx.coroutines.delay
import kotlinx.coroutines.isActive
import kotlinx.coroutines.launch
import java.time.OffsetDateTime

class SmsGatewayService : Service() {
    private val serviceScope = CoroutineScope(SupervisorJob() + Dispatchers.IO)
    private lateinit var preferences: AppPreferences
    private lateinit var api: GatewayApi
    private lateinit var smsSender: SmsSender
    private var workerJob: Job? = null

    override fun onCreate() {
        super.onCreate()
        preferences = AppPreferences(this)
        api = GatewayApi(preferences)
        smsSender = SmsSender(this)
        createNotificationChannel()
    }

    override fun onStartCommand(intent: Intent?, flags: Int, startId: Int): Int {
        if (intent?.action == ACTION_STOP) {
            preferences.serviceEnabled = false
            stopForeground(STOP_FOREGROUND_REMOVE)
            stopSelf()
            return START_NOT_STICKY
        }

        preferences.serviceEnabled = true
        startForeground(NOTIFICATION_ID, buildNotification())
        ensureWorker()
        return START_STICKY
    }

    override fun onTaskRemoved(rootIntent: Intent?) {
        if (preferences.serviceEnabled) {
            scheduleRestart(2_000L)
        }
        super.onTaskRemoved(rootIntent)
    }

    override fun onDestroy() {
        val shouldRestart = ::preferences.isInitialized && preferences.serviceEnabled
        workerJob?.cancel()
        serviceScope.cancel()

        if (shouldRestart) {
            scheduleRestart(2_000L)
        }

        super.onDestroy()
    }

    override fun onBind(intent: Intent?): IBinder? = null

    private fun ensureWorker() {
        if (workerJob?.isActive == true) {
            return
        }

        workerJob = serviceScope.launch {
            while (isActive) {
                runCatching {
                    val token = ensureRegistered()
                    val heartbeat = api.sendHeartbeat(
                        token = token,
                        batteryLevel = getBatteryLevel(),
                        signalStrength = getSignalStrength(),
                        networkType = getNetworkType()
                    )

                    heartbeat.pairingCode?.let { preferences.pairingCode = it }
                    preferences.lastSyncAt = OffsetDateTime.now().toString()

                    if (heartbeat.paired) {
                        var shouldFetchMore = true

                        while (isActive && shouldFetchMore) {
                            val tasks = api.fetchTasks(token, TASK_FETCH_LIMIT)
                            if (tasks.isEmpty()) {
                                shouldFetchMore = false
                                continue
                            }

                            tasks.forEach { task ->
                                val result = smsSender.send(task.phoneNumber, task.message)
                                api.reportTaskResult(token, task.id, result.status, result.errorMessage)
                            }

                            shouldFetchMore = tasks.size >= TASK_FETCH_LIMIT
                        }
                    }
                }

                delay(POLL_INTERVAL_MS)
            }
        }
    }

    private suspend fun ensureRegistered(): String {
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

    private fun getBatteryLevel(): Int {
        val batteryManager = getSystemService(BATTERY_SERVICE) as BatteryManager
        return batteryManager.getIntProperty(BatteryManager.BATTERY_PROPERTY_CAPACITY)
    }

    private fun getSignalStrength(): String {
        val telephonyManager = getSystemService(TELEPHONY_SERVICE) as? TelephonyManager
        return runCatching {
            telephonyManager?.signalStrength?.level?.toString() ?: "unknown"
        }.getOrDefault("unknown")
    }

    private fun getNetworkType(): String {
        val connectivityManager = getSystemService(CONNECTIVITY_SERVICE) as ConnectivityManager
        val network = connectivityManager.activeNetwork ?: return "offline"
        val capabilities = connectivityManager.getNetworkCapabilities(network) ?: return "offline"

        return when {
            capabilities.hasTransport(NetworkCapabilities.TRANSPORT_CELLULAR) -> "cellular"
            capabilities.hasTransport(NetworkCapabilities.TRANSPORT_WIFI) -> "wifi"
            capabilities.hasTransport(NetworkCapabilities.TRANSPORT_ETHERNET) -> "ethernet"
            else -> "unknown"
        }
    }

    private fun buildNotification(): Notification {
        return NotificationCompat.Builder(this, CHANNEL_ID)
            .setSmallIcon(R.drawable.ic_stat_sms)
            .setContentTitle(getString(R.string.notification_title))
            .setContentText(getString(R.string.notification_text))
            .setOngoing(true)
            .setOnlyAlertOnce(true)
            .build()
    }

    private fun createNotificationChannel() {
        if (Build.VERSION.SDK_INT < Build.VERSION_CODES.O) {
            return
        }

        val manager = getSystemService(Context.NOTIFICATION_SERVICE) as NotificationManager
        val channel = NotificationChannel(
            CHANNEL_ID,
            getString(R.string.notification_channel_name),
            NotificationManager.IMPORTANCE_LOW
        ).apply {
            description = getString(R.string.notification_channel_desc)
        }
        manager.createNotificationChannel(channel)
    }

    private fun scheduleRestart(delayMs: Long) {
        val alarmManager = getSystemService(ALARM_SERVICE) as AlarmManager
        val restartIntent = Intent(this, SmsGatewayService::class.java).setAction(ACTION_START)
        val pendingIntent = if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.O) {
            PendingIntent.getForegroundService(
                this,
                RESTART_REQUEST_CODE,
                restartIntent,
                PendingIntent.FLAG_UPDATE_CURRENT or PendingIntent.FLAG_IMMUTABLE
            )
        } else {
            PendingIntent.getService(
                this,
                RESTART_REQUEST_CODE,
                restartIntent,
                PendingIntent.FLAG_UPDATE_CURRENT or PendingIntent.FLAG_IMMUTABLE
            )
        }

        alarmManager.setAndAllowWhileIdle(
            AlarmManager.ELAPSED_REALTIME_WAKEUP,
            SystemClock.elapsedRealtime() + delayMs,
            pendingIntent
        )
    }

    companion object {
        private const val ACTION_START = "com.smsportal.gateway.action.START"
        private const val ACTION_STOP = "com.smsportal.gateway.action.STOP"
        private const val CHANNEL_ID = "sms_gateway_service"
        private const val NOTIFICATION_ID = 9001
        private const val RESTART_REQUEST_CODE = 9002
        private const val POLL_INTERVAL_MS = 10_000L
        private const val TASK_FETCH_LIMIT = 20

        fun start(context: Context) {
            AppPreferences(context).serviceEnabled = true
            val intent = Intent(context, SmsGatewayService::class.java).setAction(ACTION_START)

            if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.O) {
                context.startForegroundService(intent)
            } else {
                context.startService(intent)
            }
        }

        fun stop(context: Context) {
            AppPreferences(context).serviceEnabled = false
            val intent = Intent(context, SmsGatewayService::class.java).setAction(ACTION_STOP)
            context.startService(intent)
        }
    }
}
