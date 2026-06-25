package com.smsportal.gateway.service

import android.app.Activity
import android.app.PendingIntent
import android.content.BroadcastReceiver
import android.content.Context
import android.content.Intent
import android.content.IntentFilter
import android.os.Build
import android.telephony.SmsManager
import com.smsportal.gateway.data.SmsDispatchResult
import kotlinx.coroutines.suspendCancellableCoroutine
import kotlin.coroutines.resume

class SmsSender(private val context: Context) {
    @Suppress("DEPRECATION")
    suspend fun send(phoneNumber: String, message: String): SmsDispatchResult = suspendCancellableCoroutine { continuation ->
        val action = "com.smsportal.gateway.SMS_SENT_${System.currentTimeMillis()}"
        val intent = Intent(action).setPackage(context.packageName)
        val pendingIntent = PendingIntent.getBroadcast(
            context,
            action.hashCode(),
            intent,
            PendingIntent.FLAG_UPDATE_CURRENT or PendingIntent.FLAG_IMMUTABLE
        )

        val receiver = object : BroadcastReceiver() {
            override fun onReceive(receivedContext: Context?, receivedIntent: Intent?) {
                runCatching { context.unregisterReceiver(this) }

                val result = if (resultCode == Activity.RESULT_OK) {
                    SmsDispatchResult(status = "sent")
                } else {
                    SmsDispatchResult(status = "failed", errorMessage = "result_code_$resultCode")
                }

                if (continuation.isActive) {
                    continuation.resume(result)
                }
            }
        }

        if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.TIRAMISU) {
            context.registerReceiver(receiver, IntentFilter(action), Context.RECEIVER_NOT_EXPORTED)
        } else {
            @Suppress("DEPRECATION")
            context.registerReceiver(receiver, IntentFilter(action))
        }

        continuation.invokeOnCancellation {
            runCatching { context.unregisterReceiver(receiver) }
        }

        try {
            val smsManager = SmsManager.getDefault()
            smsManager.sendTextMessage(phoneNumber, null, message, pendingIntent, null)
        } catch (exception: Exception) {
            runCatching { context.unregisterReceiver(receiver) }
            if (continuation.isActive) {
                continuation.resume(
                    SmsDispatchResult(status = "failed", errorMessage = exception.message ?: "sms_send_exception")
                )
            }
        }
    }
}
