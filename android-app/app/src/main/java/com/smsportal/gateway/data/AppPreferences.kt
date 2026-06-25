package com.smsportal.gateway.data

import android.content.Context
import java.util.UUID

class AppPreferences(context: Context) {
    private val prefs = context.getSharedPreferences("sms_gateway_prefs", Context.MODE_PRIVATE)

    var baseUrl: String
        get() = FIXED_BASE_URL
        set(value) {
            // URL kullanıcı tarafında değiştirilemez.
            // Setter yalnızca geriye dönük uyumluluk için bırakıldı.
        }

    var deviceUuid: String
        get() {
            val existing = prefs.getString(KEY_DEVICE_UUID, null)
            if (!existing.isNullOrBlank()) {
                return existing
            }

            val generated = UUID.randomUUID().toString()
            prefs.edit().putString(KEY_DEVICE_UUID, generated).apply()
            return generated
        }
        set(value) = prefs.edit().putString(KEY_DEVICE_UUID, value).apply()

    var deviceToken: String?
        get() = prefs.getString(KEY_DEVICE_TOKEN, null)
        set(value) = prefs.edit().putString(KEY_DEVICE_TOKEN, value).apply()

    var pairingCode: String?
        get() = prefs.getString(KEY_PAIRING_CODE, null)
        set(value) = prefs.edit().putString(KEY_PAIRING_CODE, value).apply()

    var lastSyncAt: String?
        get() = prefs.getString(KEY_LAST_SYNC_AT, null)
        set(value) = prefs.edit().putString(KEY_LAST_SYNC_AT, value).apply()

    var serviceEnabled: Boolean
        get() = prefs.getBoolean(KEY_SERVICE_ENABLED, true)
        set(value) = prefs.edit().putBoolean(KEY_SERVICE_ENABLED, value).apply()

    var batteryOptimizationPrompted: Boolean
        get() = prefs.getBoolean(KEY_BATTERY_OPTIMIZATION_PROMPTED, false)
        set(value) = prefs.edit().putBoolean(KEY_BATTERY_OPTIMIZATION_PROMPTED, value).apply()

    companion object {
        private const val KEY_DEVICE_UUID = "device_uuid"
        private const val KEY_DEVICE_TOKEN = "device_token"
        private const val KEY_PAIRING_CODE = "pairing_code"
        private const val KEY_LAST_SYNC_AT = "last_sync_at"
        private const val KEY_SERVICE_ENABLED = "service_enabled"
        private const val KEY_BATTERY_OPTIMIZATION_PROMPTED = "battery_optimization_prompted"
        private const val FIXED_BASE_URL = "https://ofishesap.com/api/v1"
    }
}
