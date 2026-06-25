package com.smsportal.gateway.data

data class DeviceRegistrationResult(
    val deviceId: Int,
    val pairingCode: String,
    val token: String
)

data class HeartbeatResult(
    val paired: Boolean,
    val pairingCode: String?
)

data class GatewayTask(
    val id: Int,
    val phoneNumber: String,
    val message: String
)

data class QrPairResult(
    val paired: Boolean,
    val pairingCode: String?,
    val message: String?
)

data class SmsDispatchResult(
    val status: String,
    val errorMessage: String? = null
)
