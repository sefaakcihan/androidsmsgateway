package com.smsportal.gateway.service

import android.content.BroadcastReceiver
import android.content.Context
import android.content.Intent
import com.smsportal.gateway.data.AppPreferences

class BootReceiver : BroadcastReceiver() {
    override fun onReceive(context: Context, intent: Intent?) {
        val action = intent?.action ?: return

        if (action == Intent.ACTION_BOOT_COMPLETED || action == Intent.ACTION_MY_PACKAGE_REPLACED) {
            if (AppPreferences(context).serviceEnabled) {
                SmsGatewayService.start(context)
            }
        }
    }
}
