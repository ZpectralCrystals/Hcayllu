
const jc_dias_de_semana = ['DOM','LUN','MAR','MIE','JUE','VIE','SAB'];

/*
    var rangos = [
        {
            name: 'VACACIONES',
            background: '#04AA6D',
            color: '#FFFFFF',
            start: '2025-02-01',
            end: '2025-02-10',
        },
        {
            name: 'TRABAJO',
            background: '#5046b9',
            color: '#FFFFFF',
            start: '2025-01-15',
            end: '2025-01-20',
        }
    ];
    var dias = [
        {                    
            day: '2025-02-03'
        }
    ];


    */

function jc_calendario_render(
    jc_contenedor,
    jc_year_month,
    jc_rangos      
) {

    const jc_inicio_dia = new Date(jc_year_month+'-01 00:00:00');
    //calculamos primer dia del calendario ([0,0])
    var jc_dia_calendario = new Date(jc_inicio_dia); 

    var jc_html_calendar_head = '<tr><th class="caldesc">GUARDIA</th>';
    var jc_html_calendar_body = '';

    //Inicializamos lineas vacias
    var lineas = [];
    for (let i = 0; i < jc_rangos.length; i++) {
        lineas.push('<td class="caldesc">'+jc_rangos[i].nombre+'</td>');
    }
    
    //
    while (jc_inicio_dia.getMonth() === jc_dia_calendario.getMonth()) {
        var jc_dia_calendario_numero = jc_dia_calendario.getDate();
        let jc_dia_semana = jc_dias_de_semana[jc_dia_calendario.getDay()];       
        //Lineas
        for (let i = 0; i < jc_rangos.length; i++) {
            lineas[i] += '<td><div class="dia_contenido">';          
            
            //Rangos
            lineas[i] +=  jc_get_dia_rango(jc_rangos[i].programaciones, jc_dia_calendario);

            lineas[i] += '</div></td>';
        } 
        //header
        jc_html_calendar_head += '<th class="'+(jc_dia_calendario.getDay() == 0 ? 'dia_semana':'')+'"><div class="jc_sub_head">'+jc_dia_semana+'</div><div>'+jc_dia_calendario_numero+'</div></th>';       
        //siguiente fecha
        let jc_nuevo_dia_calenario = jc_dia_calendario.setDate(jc_dia_calendario.getDate() + 1);
        jc_dia_calendario = new Date(jc_nuevo_dia_calenario);
    }

    jc_html_calendar_head += '</tr>';  
    
    for (let i = 0; i < jc_rangos.length; i++) {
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

/*
    jc_rangos = [
        {
            asiste: 1,
            esperado: 1,
            fecha_inicio: '2025-01-01',
            fecha_fin: '2025-01-10',
        }
    ]
*/

function jc_get_dia_rango(jc_rangos, jc_dia) {
    var jc_result = '';
    var jc_existe = false;

    for (let i = 0; i < jc_rangos.length; i++) {
        var jc_rango = jc_rangos[i];
        var jc_rango_start =  new Date(jc_rango.fecha_inicio.substring(0,10)+' 00:00:00');
        var jc_rango_end =  new Date(jc_rango.fecha_fin.substring(0,10)+' 23:59:00');

        if(jc_dia >= jc_rango_start && jc_dia <= jc_rango_end && jc_existe == false) {
            
            var jc_lado = '';
            if(jc_dia.getFullYear() === jc_rango_start.getFullYear() && jc_dia.getMonth() === jc_rango_start.getMonth() && jc_dia.getDate() === jc_rango_start.getDate()) {
                jc_lado = 'inicio';
            } else if(jc_dia.getFullYear() === jc_rango_end.getFullYear() && jc_dia.getMonth() === jc_rango_end.getMonth() && jc_dia.getDate() === jc_rango_end.getDate()) {
                jc_lado = 'fin';               
            }

            jc_result += '<div class="programacion '+jc_lado+' '+(jc_rango.asiste == 1 ? 'asiste':'')+' '+(jc_rango.esperado == 1 ? 'esperado':'')+'" onclick="jc_accion(\''+jc_rango.id+'\')"><div class="min_estado">'+jc_rango.guardiania_estado.abreviatura+'</div></div>';
            jc_existe = true;
        }   
    }

    return jc_result;
}

/*
    jc_actividades = [
        {
            name: '-',
            color: '-',
            day: '2025-01-01'
        }
    ]
*/

function jc_get_dia_actividad(jc_actividades, jc_dia) {
    var jc_result = '';
    var jc_existe = false;

    for (let i = 0; i < jc_actividades.length; i++) {
        var jc_actividad_dia =  new Date(jc_actividades[i].day+' 00:00:00');

        if(jc_dia.getFullYear() === jc_actividad_dia.getFullYear() && jc_dia.getMonth() === jc_actividad_dia.getMonth() && jc_dia.getDate() === jc_actividad_dia.getDate() && jc_existe == false) {
            jc_result = '<div class="actividad_estado" style="background-color: '+jc_actividades[i].color+'; color: '+get_color_background(jc_actividades[i].color)+';" title="'+jc_actividades[i].title+'">'+jc_actividades[i].name+'</div>';
            jc_existe = true;
        }
    }

    return jc_result;
}