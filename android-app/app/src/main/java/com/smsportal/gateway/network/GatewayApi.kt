package com.smsportal.gateway.network

import com.smsportal.gateway.data.AppPreferences
import com.smsportal.gateway.data.DeviceRegistrationResult
import com.smsportal.gateway.data.GatewayTask
import com.smsportal.gateway.data.HeartbeatResult
import com.smsportal.gateway.data.QrPairResult
import kotlinx.coroutines.Dispatchers
import kotlinx.coroutines.withContext
import okhttp3.MediaType.Companion.toMediaType
import okhttp3.OkHttpClient
import okhttp3.Request
import okhttp3.RequestBody.Companion.toRequestBody
import org.json.JSONArray
import org.json.JSONObject

class GatewayApi(private val preferences: AppPreferences) {
    private val client = OkHttpClient()
    private val jsonMediaType = "application/json; charset=utf-8".toMediaType()

    suspend fun registerDevice(
        deviceUuid: String,
        deviceName: String,
        brand: String,
        model: String,
        androidVersion: String,
        appVersion: String,
        phoneNumber: String = ""
    ): DeviceRegistrationResult {
        val payload = JSONObject()
            .put("device_uuid", deviceUuid)
            .put("device_name", deviceName)
            .put("brand", brand)
            .put("model", model)
            .put("android_version", androidVersion)
            .put("phone_number", phoneNumber)
            .put("app_version", appVersion)

        val response = post("/devices/register", payload)
        val body = JSONObject(response)
        val device = body.getJSONObject("device")

        return DeviceRegistrationResult(
            deviceId = device.getInt("id"),
            pairingCode = device.getString("pairing_code"),
            token = body.getString("token")
        )
    }

    suspend fun sendHeartbeat(
        token: String,
        batteryLevel: Int,
        signalStrength: String,
        networkType: String,
        status: String = "online"
    ): HeartbeatResult {
        val payload = JSONObject()
            .put("battery_level", batteryLevel)
            .put("signal_strength", signalStrength)
            .put("network_type", networkType)
            .put("status", status)

        val response = post("/devices/heartbeat", payload, token)
        val body = JSONObject(response)
        val device = body.optJSONObject("device")

        return HeartbeatResult(
            paired = body.optBoolean("paired", false),
            pairingCode = device?.optString("pairing_code")
        )
    }

    suspend fun fetchTasks(token: String, limit: Int = 20): List<GatewayTask> {
        val safeLimit = limit.coerceIn(1, 200)
        val response = get("/devices/tasks?limit=$safeLimit", token)
        val body = JSONObject(response)
        val tasks = body.optJSONArray("tasks") ?: JSONArray()
        val items = mutableListOf<GatewayTask>()

        for (index in 0 until tasks.length()) {
            val task = tasks.getJSONObject(index)
            items += GatewayTask(
                id = task.getInt("id"),
                phoneNumber = task.getString("phone_number"),
                message = task.getString("message")
            )
        }

        return items
    }

    suspend fun reportTaskResult(token: String, taskId: Int, status: String, errorMessage: String? = null) {
        val payload = JSONObject()
            .put("status", status)
            .put("error_message", errorMessage ?: "")

        post("/devices/tasks/$taskId/result", payload, token)
    }

    suspend fun pairDeviceByQr(token: String, pairToken: String): QrPairResult {
        val payload = JSONObject().put("pair_token", pairToken)
        val response = post("/devices/pair/qr", payload, token)
        val body = JSONObject(response)
        val device = body.optJSONObject("device")

        return QrPairResult(
            paired = body.optBoolean("paired", false),
            pairingCode = device?.optString("pairing_code"),
            message = body.optString("message")
        )
    }

    private suspend fun get(path: String, bearerToken: String? = null): String {
        return withContext(Dispatchers.IO) {
            val requestBuilder = Request.Builder()
                .url(preferences.baseUrl + path)
                .get()

            if (!bearerToken.isNullOrBlank()) {
                requestBuilder.addHeader("Authorization", "Bearer $bearerToken")
            }

            client.newCall(requestBuilder.build()).execute().use { response ->
                val responseText = response.body?.string().orEmpty()
                if (!response.isSuccessful) {
                    throw IllegalStateException(extractErrorMessage(response.code, responseText))
                }

                responseText
            }
        }
    }

    private suspend fun post(path: String, payload: JSONObject, bearerToken: String? = null): String {
        return withContext(Dispatchers.IO) {
            val requestBuilder = Request.Builder()
                .url(preferences.baseUrl + path)
                .post(payload.toString().toRequestBody(jsonMediaType))
                .addHeader("Content-Type", "application/json")

            if (!bearerToken.isNullOrBlank()) {
                requestBuilder.addHeader("Authorization", "Bearer $bearerToken")
            }

            client.newCall(requestBuilder.build()).execute().use { response ->
                val responseText = response.body?.string().orEmpty()
                if (!response.isSuccessful) {
                    throw IllegalStateException(extractErrorMessage(response.code, responseText))
                }

                responseText
            }
        }
    }

    private fun extractErrorMessage(httpCode: Int, body: String): String {
        if (body.isNotBlank()) {
            val apiMessage = runCatching {
                JSONObject(body).optString("message")
            }.getOrDefault("")

            if (apiMessage.isNotBlank()) {
                return apiMessage
            }
        }

        return "HTTP $httpCode"
    }
}
