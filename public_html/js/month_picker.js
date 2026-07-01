const mp_meses = [ 'ENE', 'FEB', 'MAR', 'ABR', 'MAY', 'JUN', 'JUL', 'AGO', 'SEP', 'OCT', 'NOV', 'DIC' ];

var mp_mes = null;
var mp_year = null;
var mp_year_select = null;
var mp_input = null;

function mp_iniciar(mp_input_init) {

    const ahora = new Date();
    mp_year = ahora.getFullYear();
    mp_mes = ahora.getMonth();
    mp_input = mp_input_init;

    $('<div id="mp_container" class="row g-2 mp_container">'+
        '<div class="col-auto">'+
            '<button id="mp_prev" class="btn btn-icon" onclick="mp_month_prev();">'+
                '<svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-chevron-left"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M15 6l-6 6l6 6" /></svg>'+
            '</button>'+
        '</div>'+
        '<div class="col">'+
            '<button id="mp_button" class="btn btn-primary" onclick="mp_select();">'+
                mp_meses[mp_mes]+' / '+mp_year+
            '</button>'+
        '</div> '+
        '<div class="col-auto">'+
            '<button id="mp_next" class="btn btn-icon" onclick="mp_month_next();">'+
                '<svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-chevron-right"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 6l6 6l-6 6" /></svg>'+
            '</button> '+
        '</div>'+ 
        '<div id="mp_selector" class="mp_selector">'+           
        '</div>'+
    '</div>').insertAfter(mp_input);

    $(mp_input).val(mp_year+'-'+(mp_mes+1).toString().padStart(2, '0')).trigger("change");  
}

function mp_select() {
    if($("#mp_container").hasClass("active")) {
        $("#mp_container").removeClass("active");
    } else {
        $("#mp_container").addClass("active");
    }
    mp_year_select = mp_year;
    mp_render();
}

function mp_month_prev() {
    mp_mes = mp_mes - 1;
    if(mp_mes < 0) {
        mp_mes = 11;
        mp_year = mp_year - 1;
    }
    $(mp_input).val(mp_year+'-'+(mp_mes+1).toString().padStart(2, '0')).trigger("change");
    $("#mp_container").removeClass("active");
    $("#mp_button").html(mp_meses[mp_mes]+' / '+mp_year);    
}

function mp_month_next() {
    mp_mes = mp_mes + 1;
    if(mp_mes > 11) {
        mp_mes = 0;
        mp_year = mp_year + 1;
    }
    $(mp_input).val(mp_year+'-'+(mp_mes+1).toString().padStart(2, '0')).trigger("change");
    $("#mp_container").removeClass("active");
    $("#mp_button").html(mp_meses[mp_mes]+' / '+mp_year);    
}

function mp_render() {
    $("#mp_selector").html(
        '<div class="mp_table">'+
            '<div class="mp_row">'+
                '<div class="mp_cell"><button class="mp_btn" style="width: 42px;" onclick="mp_year_prev();"><svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-chevron-left"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M15 6l-6 6l6 6" /></svg></button></div>'+
                '<div class="mp_cell" style="width: 100%;"><div class="mp_label">'+mp_year_select+'</div></div>'+
                '<div class="mp_cell"><button class="mp_btn" style="width: 42px;" onclick="mp_year_next();"><svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-chevron-right"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 6l6 6l-6 6" /></svg></button></div>'+
            '</div>'+
        '</div>'+
        '<div class="mp_table">'+                
            '<div class="mp_row">'+
                '<div class="mp_cell mp_30"><button class="mp_btn '+(mp_year_select == mp_year && mp_mes == 0 ? 'active':'')+'" onclick="mp_select_month(0,'+mp_year_select+');">ENE</button></div>'+
                '<div class="mp_cell mp_30"><button class="mp_btn '+(mp_year_select == mp_year && mp_mes == 1 ? 'active':'')+'" onclick="mp_select_month(1,'+mp_year_select+');">FEB</button></div>'+
                '<div class="mp_cell mp_30"><button class="mp_btn '+(mp_year_select == mp_year && mp_mes == 2 ? 'active':'')+'" onclick="mp_select_month(2,'+mp_year_select+');">MAR</button></div>'+
            '</div>'+
            '<div class="mp_row">'+
                '<div class="mp_cell mp_30"><button class="mp_btn '+(mp_year_select == mp_year && mp_mes == 3 ? 'active':'')+'" onclick="mp_select_month(3,'+mp_year_select+');">ABR</button></div>'+
                '<div class="mp_cell mp_30"><button class="mp_btn '+(mp_year_select == mp_year && mp_mes == 4 ? 'active':'')+'" onclick="mp_select_month(4,'+mp_year_select+');">MAY</button></div>'+
                '<div class="mp_cell mp_30"><button class="mp_btn '+(mp_year_select == mp_year && mp_mes == 5 ? 'active':'')+'" onclick="mp_select_month(5,'+mp_year_select+');">JUN</button></div>'+
            '</div>'+
            '<div class="mp_row">'+
                '<div class="mp_cell mp_30"><button class="mp_btn '+(mp_year_select == mp_year && mp_mes == 6 ? 'active':'')+'" onclick="mp_select_month(6,'+mp_year_select+');">JUL</button></div>'+
                '<div class="mp_cell mp_30"><button class="mp_btn '+(mp_year_select == mp_year && mp_mes == 7 ? 'active':'')+'" onclick="mp_select_month(7,'+mp_year_select+');">AGO</button></div>'+
                '<div class="mp_cell mp_30"><button class="mp_btn '+(mp_year_select == mp_year && mp_mes == 8 ? 'active':'')+'" onclick="mp_select_month(8,'+mp_year_select+');">SEP</button></div>'+
            '</div>'+
            '<div class="mp_row">'+
                '<div class="mp_cell mp_30"><button class="mp_btn '+(mp_year_select == mp_year && mp_mes == 9 ? 'active':'')+'" onclick="mp_select_month(9,'+mp_year_select+');">OCT</button></div>'+
                '<div class="mp_cell mp_30"><button class="mp_btn '+(mp_year_select == mp_year && mp_mes == 10 ? 'active':'')+'" onclick="mp_select_month(10,'+mp_year_select+');">NOV</button></div>'+
                '<div class="mp_cell mp_30"><button class="mp_btn '+(mp_year_select == mp_year && mp_mes == 11 ? 'active':'')+'" onclick="mp_select_month(11,'+mp_year_select+');">DIC</button></div>'+
            '</div>'+
        '</div>'
    );   
}

function mp_year_prev() {
    mp_year_select = mp_year_select - 1;
    mp_render();
}

function mp_year_next() {
    mp_year_select = mp_year_select + 1;
    mp_render();
}

function mp_select_month(mp_m, mp_y) {
    mp_mes = mp_m;
    mp_year = mp_y;
    $(mp_input).val(mp_year+'-'+(mp_mes+1).toString().padStart(2, '0')).trigger("change");
    $("#mp_button").html(mp_meses[mp_mes]+' / '+mp_year);
    $("#mp_container").removeClass("active");
}