package com.farmhouse.hcaylluapp.models

data class HorarioDetail (
    val id: Int,
    val servicioTipoId: Int = 0,
    val turnoId: Int = 0,
    val nombre: String = "",
    val abreviatura: String = "",
    val horaInicio: String = "",
    val horaFin: String = ""
)
