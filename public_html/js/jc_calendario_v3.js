const jc_dias_de_semana = ['DOM','LUN','MAR','MIE','JUE','VIE','SAB'];


function jc_calendario_render(
    jc_contenedor,
    jc_year_month,
    jc_rangos      
) {

    //calculamos primer dia del calendario 
    const jc_inicio_dia = new Date(jc_year_month+'-01 00:00:00');    
    var jc_dia_calendario = new Date(jc_inicio_dia); 

    //INICIO
    var jc_html_calendar_head = '<tr><th class="caldesc">EMPLEADO</th><th>GRD</th>';
    var jc_html_calendar_body = '';

    //Inicializamos lineas vacias (empleados)
    var lineas = [];
    for (let i = 0; i < jc_rangos.empleados.length; i++) {
        lineas.push('<td class="caldesc">'+jc_rangos.empleados[i].nombre+' '+jc_rangos.empleados[i].apaterno+' '+jc_rangos.empleados[i].amaterno+'</td><td>'+jc_rangos.empleados[i].guardiania.abreviatura+'</td>');
    }

    //Recorremos el calendario
    while (jc_inicio_dia.getMonth() === jc_dia_calendario.getMonth()) {
        var jc_dia_calendario_numero = jc_dia_calendario.getDate();//dia numero
        let jc_dia_semana = jc_dias_de_semana[jc_dia_calendario.getDay()];//dia letra

        //Lineas
        for (let i = 0; i < jc_rangos.empleados.length; i++) {
            lineas[i] += '<td><div class="dia_contenido">';

            //empleado programacion
            lineas[i] += jc_get_dia_empleado(jc_rangos.empleados[i].programaciones, jc_dia_calendario, jc_rangos.empleados[i]);

            var guardiania_empleado = null;
            for (let j = 0; j < jc_rangos.guardianias.length; j++) {
                if(jc_rangos.guardianias[j].id == jc_rangos.empleados[i].guardiania_id) {
                    guardiania_empleado = jc_rangos.guardianias[j];
                    break;
                }               
            }

            //guardiania programacion
            if(guardiania_empleado != null) {
                lineas[i] += jc_get_dia_guardiania(jc_rangos.empleados[i].id, guardiania_empleado.programaciones, jc_dia_calendario);
            }

            lineas[i] += '</div></td>';
        }

        //header
        jc_html_calendar_head += '<th class="'+(jc_dia_calendario.getDay() == 0 ? 'dia_semana':'')+'"><div class="jc_sub_head">'+jc_dia_semana+'</div><div>'+jc_dia_calendario_numero+'</div></th>';       
        //siguiente fecha
        let jc_nuevo_dia_calenario = jc_dia_calendario.setDate(jc_dia_calendario.getDate() + 1);
        jc_dia_calendario = new Date(jc_nuevo_dia_calenario);
    }

    jc_html_calendar_head += '</tr>';  
    
    for (let i = 0; i < jc_rangos.empleados.length; i++) {
        jc_html_calendar_body += '<tr>'+lineas[i]+'</tr>';
    }

    $(jc_contenedor).html(
        '<div class="calendario_responsive">'+
            '<table class="calendario thirty">'+
                '<thead id="calendario_head">'+jc_html_calendar_head+'</thead>'+  
                '<tbody id="calendario_body">'+jc_html_calendar_body+'</tbody>'+ 
            '</table>'+
        '</div>'
    );
}

function jc_get_dia_empleado(jc_programaciones, jc_dia, jc_empleado) {
    var jc_result = '';
    var jc_existe = false;

    for (let i = 0; i < jc_programaciones.length; i++) {
        var jc_programacion_start =  new Date(jc_programaciones[i].fecha_inicio.substring(0,10)+' 00:00:00');
        var jc_programacion_end =  new Date(jc_programaciones[i].fecha_fin.substring(0,10)+' 23:59:00');

        if(jc_dia >= jc_programacion_start && jc_dia <= jc_programacion_end && jc_existe == false) {
            var jc_lado = '';
            if(jc_dia.getFullYear() === jc_programacion_start.getFullYear() && jc_dia.getMonth() === jc_programacion_start.getMonth() && jc_dia.getDate() === jc_programacion_start.getDate()) {
                jc_lado = 'inicio';
            } else if(jc_dia.getFullYear() === jc_programacion_end.getFullYear() && jc_dia.getMonth() === jc_programacion_end.getMonth() && jc_dia.getDate() === jc_programacion_end.getDate()) {
                jc_lado = 'fin';               
            }

            jc_result += '<div class="programacion mb-2 '+jc_lado+' '+(jc_programaciones[i].asiste == 1 ? 'asiste':'')+' '+(jc_programaciones[i].esperado == 1 ? 'esperado':'')+'" onclick="jc_accion(\''+jc_programaciones[i].id+'\')">'+jc_get_siglas(jc_programaciones[i], jc_dia, jc_empleado)+'</div>';
            jc_existe = true;
        }
    }

    return jc_result;
}

function jc_get_dia_guardiania(empid, jc_programaciones, jc_dia) {
    var jc_result = '';
    var jc_existe = false;

    for (let i = 0; i < jc_programaciones.length; i++) {       
        var jc_programacion_start =  new Date(jc_programaciones[i].fecha_inicio.substring(0,10)+' 00:00:00');
        var jc_programacion_end =  new Date(jc_programaciones[i].fecha_fin.substring(0,10)+' 23:59:00');

        if(jc_dia >= jc_programacion_start && jc_dia <= jc_programacion_end && jc_existe == false) {            
            var jc_lado = '';
            if(jc_dia.getFullYear() === jc_programacion_start.getFullYear() && jc_dia.getMonth() === jc_programacion_start.getMonth() && jc_dia.getDate() === jc_programacion_start.getDate()) {
                jc_lado = '';
            } else if(jc_dia.getFullYear() === jc_programacion_end.getFullYear() && jc_dia.getMonth() === jc_programacion_end.getMonth() && jc_dia.getDate() === jc_programacion_end.getDate()) {
                jc_lado = '';               
            }
            
            jc_result += '<div onclick="jc_guardia(\''+empid+'\','+jc_programaciones[i].asiste+',\''+jc_programaciones[i].fecha_inicio+'\',\''+jc_programaciones[i].fecha_fin+'\');" class="d-block programacion min '+jc_lado+' '+(jc_programaciones[i].asiste == 1 ? 'asiste':'')+' '+(jc_programaciones[i].esperado == 1 ? 'esperado':'')+'"></div>';
            jc_existe = true;
        }   
    }
    return jc_result;    
}

function jc_get_siglas(jc_programacion, jc_dia, jc_empleado) { 

    if(jc_empleado.turno_id == 3 && jc_programacion.asiste == 1) {// turno D/N
        var res = '<div class="min_estado">-</div>';
        for(let i = 0; i < jc_programacion.programacion_empleado_turnos.length; i++) {
            var jc_programacion_turno_start =  new Date(jc_programacion.programacion_empleado_turnos[i].fecha_inicio.substring(0,10)+' 00:00:00');
            var jc_programacion_turno_end =  new Date(jc_programacion.programacion_empleado_turnos[i].fecha_fin.substring(0,10)+' 23:59:00');

            if(jc_dia >= jc_programacion_turno_start && jc_dia <= jc_programacion_turno_end) {
                if(jc_programacion.programacion_empleado_turnos[i].turno_id == 1 ) {
                    res = '<div class="min_estado turno_dia">'+jc_programacion.programacion_empleado_turnos[i].turno.abreviatura.substring(0,1)+'</div>';
                } else {
                    res = '<div class="min_estado turno_noche">'+jc_programacion.programacion_empleado_turnos[i].turno.abreviatura.substring(0,1)+'</div>';
                }                
                break;
            }
        }
        return res;            
    } else {
        return '<div class="min_estado">'+jc_programacion.guardiania_estado.abreviatura+'</div>';
    }
}