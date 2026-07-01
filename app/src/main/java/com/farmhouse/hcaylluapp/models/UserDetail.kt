package com.farmhouse.hcaylluapp.models

data class UserDetail (
    val id: Int = 0,
    val userTipoId: Int = 0,//asoc_tipo: 0-empresa, 1-proveedor
    val nombre: String = "",
    val identidadTipo: String = "",//dni
    val numeroDocumento: String = "",
    val apodo: String = "",
    val rolApp: String = "",//asistencia, alimentacion (solo empresa)

    val orgId: Int = 0,//id de proveedor: 0-empresa, n-proveedor_id
    val orgServicioId: Int = 0,//servicio_tipo: 0-asistencia, 1-hospedaje (99-no asignado)
    val orgServicioNombre: String = "",
    val orgNombre: String = "",

    val sedeId: Int = 0,
    val sedeNombre: String = "",

    val email: String = "",
    val token: String = "",
    val tokenType: String = "",
    val appVersion: String = ""
)