package com.farmhouse.hcaylluapp.models

data class EmpleadoDetail (
    val id: Int = 0,
    val codigo: String = "",
    val asocTipo: Int = 0,
    val nroDocumento: String = "",
    val nombre: String = "",
    val apaterno: String = "",
    val amaterno: String = "",
    val identidadDocumento: String = "",
    val area: String = "",
    val categoria: String = "",
    val cargo: String = "",
    val turnoId: Int = 0,
    val turno: String = "",
    val guardia: String = "",
    val hospedajeId: Int = 0,
    val hospedajeText: String = ""
)