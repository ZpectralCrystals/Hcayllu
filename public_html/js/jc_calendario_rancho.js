
const lightColors = [
    "#E8F5E9", // Light Green
    "#FFF3E0", // Light Orange
    "#E3F2FD", // Light Blue   
    "#F3E5F5", // Light Purple
    "#F8F9FA", // Light Gray
    "#FBE9E7", // Light Coral
    "#FFFDE7", // Light Yellow   
    "#E1F5FE", // Light Cyan
    "#F9FBE7", // Light Lime
    "#FCE4EC",  // Light Pink      
];

function jc_render_Calendario(
    jc_contenedor,
    jc_fecha_inicio,
    jc_fecha_final,
    jc_horarios,
    jc_empleados,
    jc_programaciones,
    jc_marcaciones
) {

    var jc_dia_calendario = new Date(jc_fecha_inicio+' 00:00:00');
    var jc_dia_final = new Date(jc_fecha_final+' 23:59:59');
    
    //INICIO
    var jc_html_calendar_head_1 = '<th colspan="3">EMPLEADOS</th>';
    var jc_html_calendar_head_2 = '<th>NOMBRE</th><th>GRD</th><th>TURNO</th>';
    var jc_html_calendar_body = '';

    //filas
    var filas = [];
    for (let i = 0; i < jc_empleados.length; i++) {
        filas.push('<td class="nombres">'+jc_empleados[i].nombre+' '+jc_empleados[i].apaterno+' '+jc_empleados[i].amaterno+'</td><td class="text-center pd">'+jc_empleados[i].guardiania.abreviatura+'</td><td class="text-center pd">'+jc_empleados[i].turno.abreviatura+'</td>');
    }

    //totales
    var totales = [];
    for (let i = 0; i < jc_empleados.length; i++) {
        totales.push([0, 0, 0]);//1, X, E
    }

    //Recorremos el calendario
    while (jc_dia_calendario.getTime() <= jc_dia_final.getTime()) {
        //dia en formato d/m/Y
        var jc_dia_calendario_text = ceros(jc_dia_calendario.getDate(),2)+'/'+ceros((jc_dia_calendario.getMonth()+1),2)+'/'+jc_dia_calendario.getFullYear();
        jc_html_calendar_head_1 += '<th class="text-center" colspan="'+(jc_horarios.length + 1)+'">'+jc_dia_calendario_text+'</th>';

        //agregamos la fila de los horarios en la cabecera
        for (let h = 0; h < jc_horarios.length; h++) { //recorremos horarios (DES,ALM,CEN)
            jc_html_calendar_head_2 += '<th class="text-center" style="background-color: '+lightColors[h]+';">'+jc_horarios[h].abreviatura+'</th>';
        }
        
        jc_html_calendar_head_2 += '<th class="text-center" style="background-color: '+lightColors[jc_horarios.length]+';">RAN</th>';////fuera de horario (RAN)

        //recorremos los empleados
        for (let i = 0; i < jc_empleados.length; i++) {
            //buscamos si tiene programacion para el dia (1:tiene programacion, 2: un dia antes de la programacion, 3: un dia despues de la programacion, 0: no tiene programacion)
            const [tiene_programacion, programacion_encontrada] = obtener_programacion_empleado(jc_empleados[i], jc_programaciones, jc_dia_calendario);
            //obtnemos el turno del empleado
            var empleado_turno_id = obtener_turno(jc_empleados[i], jc_dia_calendario, programacion_encontrada);
           
            //recorremos horarios
            for (let h = 0; h < jc_horarios.length; h++) {       
                //obtenemos la marcacion del empleado para el dia y horario
                var marcacion = obtener_marcacion_empleado(jc_empleados[i], jc_marcaciones, jc_dia_calendario, jc_horarios[h], empleado_turno_id, tiene_programacion);

                //
                if (marcacion.contenido == '1') {
                    totales[i][0] += 1;                    
                } else if (marcacion.contenido == 'X') {
                    totales[i][1] += 1;
                }  else if (marcacion.contenido == 'E') {
                    totales[i][2] += 1;
                }
                //
                filas[i] += '<td class="pd text-center">'+html_marcacion(marcacion, tiene_programacion)+'</td>';
            }
            
            //obtenemos la marcacion del empleado fuera de horario
            var marcacion = obtener_marcacion_empleado(jc_empleados[i], jc_marcaciones, jc_dia_calendario, null, empleado_turno_id, (empleado_turno_id == turno_dia ? 0 : tiene_programacion));

            //
            if (marcacion.contenido == '1') {
                totales[i][0] += 1;                    
            } else if (marcacion.contenido == 'X') {
                totales[i][1] += 1;
            } else if (marcacion.contenido == 'E') {
                totales[i][2] += 1;
            }
            //
            filas[i] += '<td class="pd text-center">'+html_marcacion(marcacion, tiene_programacion)+'</td>';

        }      
        
        //siguiente fecha
        let jc_nuevo_dia_calenario = jc_dia_calendario.setDate(jc_dia_calendario.getDate() + 1);
        jc_dia_calendario = new Date(jc_nuevo_dia_calenario);
    }

    for (let i = 0; i < filas.length; i++) {
        jc_html_calendar_body += '<tr>'+filas[i]+'<td class="text-center">'+totales[i][0]+'</td><td class="text-center">'+totales[i][1]+'</td><td class="text-center">'+totales[i][2]+'</td><td class="text-center">'+(totales[i][0] + totales[i][1] + totales[i][2])+'</td></tr>';     
    }

    var scrollPosition = $("#calendario_container").scrollLeft();
    $(jc_contenedor).html(       
        '<table class="calendario">'+
            '<thead id="calendario_head"><tr>'+jc_html_calendar_head_1+'<th class="text-center" rowspan="2">MARCADO<br>[1]</th><th class="text-center" rowspan="2">FALTA<br>[X]</th><th class="text-center" rowspan="2">ENTREGADO<br>[E]</th><th class="text-center" rowspan="2">TOTAL</th></tr><tr>'+jc_html_calendar_head_2+'</tr></thead>'+  
            '<tbody id="calendario_body">'+jc_html_calendar_body+'</tbody>'+ 
        '</table>'        
    );    
    $("#calendario_container").scrollLeft(scrollPosition);
}

//
function obtener_programacion_empleado(empleado, programaciones, fecha) {
    for (let i = 0; i < programaciones.length; i++) {
        var programacion_fecha_inicio = new Date(programaciones[i].fecha_inicio);
        var programacion_fecha_fin = new Date(programaciones[i].fecha_fin);
        var programacion_fecha_previa = new Date(programacion_fecha_inicio);
        programacion_fecha_previa.setDate(programacion_fecha_previa.getDate() - 1);
        var programacion_fecha_posterior = new Date(programacion_fecha_fin);
        programacion_fecha_posterior.setDate(programacion_fecha_posterior.getDate() + 1);

        if (programaciones[i].empleado_id == empleado.id) {
            if (fecha >= programacion_fecha_inicio && fecha <= programacion_fecha_fin) {
                return [1, programaciones[i]];
            }

            if (fecha.getTime() === programacion_fecha_previa.getTime()) {//un dia antes del inicio de la programacion
                return [2, programaciones[i]];
            }

            if (fecha.getTime() === programacion_fecha_posterior.getTime()) {//un dia despues del fin de la programacion
                return [3, programaciones[i]];
            }
        }         
    }
    return [0, null];
}

//
function obtener_marcacion_empleado(empleado, marcaciones, fecha, horario, empleado_turno_id, programado) {
    
    //buscamos si existe una marcacion
    for (let i = 0; i < marcaciones.length; i++) {
        var marcacion_fecha = new Date(marcaciones[i].fecha);
        marcacion_fecha.setHours(0,0,0,0);
        var calendario_fecha = new Date(fecha);
        calendario_fecha.setHours(0,0,0,0);

        //buscamos marcacion en horario
        if(marcaciones[i].empleado_id == empleado.id && calendario_fecha.getTime() == marcacion_fecha.getTime() && marcaciones[i].horario_id == horario?.id) {
            if(marcaciones[i].estado == 1) {
                return { marcacion_id: marcaciones[i].id,  marcacion: marcaciones[i], empleado_id: empleado.id, empleado: (empleado.nombre+' '+empleado.apaterno+' '+empleado.amaterno), fecha: fecha, horario: horario, contenido: '1', clase: 'app' };
            } else {
                return { marcacion_id: marcaciones[i].id, marcacion: marcaciones[i], empleado_id: empleado.id, empleado: (empleado.nombre+' '+empleado.apaterno+' '+empleado.amaterno), fecha: fecha, horario: horario, contenido: 'E', clase: 'entregado' };
            }
        }

        //buscamos marcacion fuera de horario
        if(marcaciones[i].empleado_id == empleado.id && calendario_fecha.getTime() == marcacion_fecha.getTime() && marcaciones[i].horario_id == null && horario == null) {
            return { marcacion_id: marcaciones[i].id, marcacion: marcaciones[i], empleado_id: empleado.id, empleado: (empleado.nombre+' '+empleado.apaterno+' '+empleado.amaterno), fecha: fecha, horario: horario, contenido: 'E', clase: 'entregado' };
        }
    }

    //si no hay marcacion, deberia tener marcacion   

    if (programado == 1) {//esta dentro de la programacion
        return { marcacion_id: null, marcacion: null, empleado_id: empleado.id, empleado: (empleado.nombre+' '+empleado.apaterno+' '+empleado.amaterno), fecha: fecha, horario: horario, contenido: 'X', clase: 'falta' };
    } else if(programado == 2 && horario?.id == horario_cena){//esta un dia antes de la programacion y horario es cena
        return { marcacion_id: null, marcacion: null, empleado_id: empleado.id, empleado: (empleado.nombre+' '+empleado.apaterno+' '+empleado.amaterno), fecha: fecha, horario: horario, contenido: 'X', clase: 'falta' };
    } else if(programado == 3 && horario?.id == horario_desayuno && empleado_turno_id != turno_dia) {//esta un dia despues de la programacion y horario es desayuno pero el empleado no es de turno dia
        return { marcacion_id: null, marcacion: null, empleado_id: empleado.id, empleado: (empleado.nombre+' '+empleado.apaterno+' '+empleado.amaterno), fecha: fecha, horario: horario, contenido: 'X', clase: 'falta' };
    } else {
        return { marcacion_id: null, marcacion: null, empleado_id: empleado.id, empleado: (empleado.nombre+' '+empleado.apaterno+' '+empleado.amaterno), fecha: fecha, horario: horario, contenido: '', clase: '' };
    }    
}

function obtener_turno(empleado, fecha, programacion_encontrada) {
    var res = turno_noche;

    if(empleado.turno_id == 3) {//es turno dia/noche buscamos si es dia o noche
        //recorremos los turnos de la programacion
        if (programacion_encontrada != null) {            
            for (let t = 0; t < programacion_encontrada.programacion_empleado_turnos.length; t++) {                
                var pgt_fecha_inicio = new Date(programacion_encontrada.programacion_empleado_turnos[t].fecha_inicio);
                var pgt_fecha_fin = new Date(programacion_encontrada.programacion_empleado_turnos[t].fecha_fin);     
                //buscamos cual de los turnos abarca la fecha
                if (pgt_fecha_inicio <= fecha && pgt_fecha_fin >= fecha) {
                    res = programacion_encontrada.programacion_empleado_turnos[t].turno_id;                    
                    break;             
                }            
            }
        }
        
    } else {
        res = empleado.turno_id;    
    }

    return res;
}

function html_marcacion(marcacion_data, programado) {
    var data = JSON.stringify(marcacion_data).replace(/'/g, "\\'").replace(/"/g, '&quot;');
    return '<div '+(marcacion_data.contenido !='' ? 'onclick="seleccionar_comida(\'' + data + '\');"':'')+' class="marcacion '+marcacion_data.clase+'">'+marcacion_data.contenido+'</div>' + (programado == 1 ? '<div class="programado"></div>':'');
}