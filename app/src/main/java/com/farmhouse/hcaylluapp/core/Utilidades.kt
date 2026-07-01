package com.farmhouse.hcaylluapp.core

import com.farmhouse.hcaylluapp.models.HorarioDetail
import java.text.SimpleDateFormat
import java.util.Calendar
import java.util.Locale

object Utilidades {


    //El string "[1,2,3]" contiene el numero 1
    fun containsNumber(listString: String?, number: Int): Boolean {
        return listString
            ?.removeSurrounding("[", "]") // Elimina los corchetes si no es null
            ?.split(",") // Divide la cadena en una lista
            ?.mapNotNull { it.toIntOrNull() } // Convierte los valores a enteros, ignorando errores
            ?.contains(number) // Verifica si el número está en la lista
            ?: false // Retorna `false` si `listString` es null
    }

    //la hora actual esta dentro del rango da alguno de los horarios en la
    fun obtenerHorario(listaHoras: List<HorarioDetail>): HorarioDetail? {
        val formato = SimpleDateFormat("HH:mm:ss", Locale.getDefault())
        val ahora = Calendar.getInstance()
        val horaActual = formato.parse(formato.format(ahora.time))!!

        return listaHoras.firstOrNull { horario ->
            val inicio = formato.parse(horario.horaInicio)!!
            val fin = formato.parse(horario.horaFin)!!

            if (fin.after(inicio)) {
                // Horario normal (no cruza medianoche)
                horaActual >= inicio && horaActual <= fin
            } else {
                // Horario que cruza la medianoche
                horaActual >= inicio || horaActual <= fin
            }
        }
    }

}