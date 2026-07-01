package com.farmhouse.hcaylluapp.models

import com.google.gson.annotations.SerializedName

data class MarcacionDetail(
    @SerializedName("id") val id: Int = 0,
    @SerializedName("empleado_id") val empleadoId: Int = 0,
    @SerializedName("empleado_nombre") val empleadoNombre: String = "",
    @SerializedName("empleado_programacion_id") val empleadoProgramacionId: Int = 0,
    @SerializedName("asoc_tipo") val asocTipo: Int = 0,
    @SerializedName("servicio_tipo_id") val servicioTipoId: Int = 0,
    @SerializedName("proveedor_id") val proveedorId: Int = 0,
    @SerializedName("sede_id") val sedeId: Int = 0,
    @SerializedName("fecha") val fecha: String = "",
    @SerializedName("valor_referencial") val valorReferencia: Double = 0.0,
    @SerializedName("horario_id") val horarioId: Int = 0,
    @SerializedName("observaciones") val observaciones: String = "",
    @SerializedName("imagen_referencial") val imagenReferencial: String = "",
    @SerializedName("user_id") val userId: Int = 0,
    @SerializedName("user_siglas") val userSiglas: String = "",
    @SerializedName("estado") val estado: Int = 0,
    @SerializedName("sync") val sync: Int = 0
)
