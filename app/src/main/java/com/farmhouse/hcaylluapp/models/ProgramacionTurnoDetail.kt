package com.farmhouse.hcaylluapp.models

data class ProgramacionTurnoDetail (
    val id: Int = 0,
    val turnoId: Int = 0,
    val empleadoProgramacionId: Int = 0,
    val fechaInicio: String = "",
    val fechaFin: String = ""
)
