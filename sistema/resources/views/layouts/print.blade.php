<style>  
    @page  
    {
        size: @yield('orientacion', 'portrait');
        margin: 40px 30px 40px 30px;       
    }    

    @section('html_body') 
    html, body {
        font-family: Arial, Helvetica, sans-serif; 
        font-size: 12px;
    }    
    @show

    footer
    {
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        height: 40px;        
        margin-bottom: -40px;            
    }

    footer .pagenum:before {
        content: counter(page);
    }
  

    /*-----------------------PADDING-*/
    .p-0 { padding: 0; }
    .p-1 { padding: .25rem; }
    .p-2 { padding: .5rem; }
    .p-3 { padding: 1rem; }
    .p-4 { padding: 1.5rem; }
    .p-5 { padding: 3rem; }

    .pt-0 { padding-top: 0; }
    .pt-1 { padding-top: .25rem; }
    .pt-2 { padding-top: .5rem; }
    .pt-3 { padding-top: 1rem; }
    .pt-4 { padding-top: 1.5rem; }
    .pt-5 { padding-top: 3rem; }

    .pb-0 { padding-bottom: 0; }
    .pb-1 { padding-bottom: .25rem; }
    .pb-2 { padding-bottom: .5rem; }
    .pb-3 { padding-bottom: 1rem; }
    .pb-4 { padding-bottom: 1.5rem; }
    .pb-5 { padding-bottom: 3rem; }

    .ps-0 { padding-left: 0; }
    .ps-1 { padding-left: .25rem; }
    .ps-2 { padding-left: .5rem; }
    .ps-3 { padding-left: 1rem; }
    .ps-4 { padding-left: 1.5rem; }
    .ps-5 { padding-left: 3rem; }

    .pe-0 { padding-right: 0; }
    .pe-1 { padding-right: .25rem; }
    .pe-2 { padding-right: .5rem; }
    .pe-3 { padding-right: 1rem; }
    .pe-4 { padding-right: 1.5rem; }
    .pe-5 { padding-right: 3rem; }

    .px-0 { padding-left: 0; padding-right: 0; }
    .px-1 { padding-left: .25rem; padding-right: .25rem; }
    .px-2 { padding-left: .5rem; padding-right: .5rem; }
    .px-3 { padding-left: 1rem; padding-right: 1rem; }
    .px-4 { padding-left: 1.5rem; padding-right: 1.5rem; }
    .px-5 { padding-left: 3rem; padding-right: 3rem; }

    .py-0 { padding-top: 0; padding-bottom: 0; }
    .py-1 { padding-top: .25rem; padding-bottom: .25rem; }
    .py-2 { padding-top: .5rem; padding-bottom: .5rem; }
    .py-3 { padding-top: 1rem; padding-bottom: 1rem; }
    .py-4 { padding-top: 1.5rem; padding-bottom: 1.5rem; }
    .py-5 { padding-top: 3rem; padding-bottom: 3rem; }

    /*-----------------------MARGIN-*/
    .m-0 { margin: 0; }
    .m-1 { margin: .25rem; }
    .m-2 { margin: .5rem; }
    .m-3 { margin: 1rem; }
    .m-4 { margin: 1.5rem; }
    .m-5 { margin: 3rem; }

    .mt-0 { margin-top: 0; }
    .mt-1 { margin-top: .25rem; }
    .mt-2 { margin-top: .5rem; }
    .mt-3 { margin-top: 1rem; }
    .mt-4 { margin-top: 1.5rem; }
    .mt-5 { margin-top: 3rem; }

    .mb-0 { margin-bottom: 0; }
    .mb-1 { margin-bottom: .25rem; }
    .mb-2 { margin-bottom: .5rem; }
    .mb-3 { margin-bottom: 1rem; }
    .mb-4 { margin-bottom: 1.5rem; }
    .mb-5 { margin-bottom: 3rem; }

    .ms-0 { margin-left: 0; }
    .ms-1 { margin-left: .25rem; }
    .ms-2 { margin-left: .5rem; }
    .ms-3 { margin-left: 1rem; }
    .ms-4 { margin-left: 1.5rem; }
    .ms-5 { margin-left: 3rem; }

    .me-0 { margin-right: 0; }
    .me-1 { margin-right: .25rem; }
    .me-2 { margin-right: .5rem; }
    .me-3 { margin-right: 1rem; }
    .me-4 { margin-right: 1.5rem; }
    .me-5 { margin-right: 3rem; }

    .mx-0 { margin-left: 0; margin-right: 0; }
    .mx-1 { margin-left: .25rem; margin-right: .25rem; }
    .mx-2 { margin-left: .5rem; margin-right: .5rem; }
    .mx-3 { margin-left: 1rem; margin-right: 1rem; }
    .mx-4 { margin-left: 1.5rem; margin-right: 1.5rem; }
    .mx-5 { margin-left: 3rem; margin-right: 3rem; }

    .my-0 { margin-top: 0; margin-bottom: 0; }
    .my-1 { margin-top: .25rem; margin-bottom: .25rem; }
    .my-2 { margin-top: .5rem; margin-bottom: .5rem; }
    .my-3 { margin-top: 1rem; margin-bottom: 1rem; }
    .my-4 { margin-top: 1.5rem; margin-bottom: 1.5rem; }
    .my-5 { margin-top: 3rem; margin-bottom: 3rem; }


    /*--------------------BORDER-*/
    .border{
        border: 1px solid black;
    }

    .border-top {
        border-top: 1px solid black;
    }

    .border-bottom {
        border-bottom: 1px solid black;
    }

    .border-start {
        border-left: 1px solid black;
    }

    .border-end {
        border-right: 1px solid black;
    }

    /*--------------------ALIGN-*/
    .text-center
    {
        text-align: center;
    }

    .text-end
    {
        text-align: right;
    } 

    .text-start
    {
        text-align: left;
    }
    
    .text-justify{
        text-align: justify;
    }

    /*---------------------SIZE-*/
    .fs-1
    {
        font-size: 2.5rem;
    }

    .fs-2
    {
        font-size: 2rem;
    }

    .fs-3
    {
        font-size: 1.75rem;
    }

    .fs-4
    {
        font-size: 1.5rem;
    }

    .fs-5
    {
        font-size: 1.25rem;
    }

    .fs-6
    {
        font-size: 1rem;
    }

    .fs-7
    {
        font-size: .75rem;
    }

    .fs-8
    {
        font-size: .5rem;
    }

    /*--------------------------WEIGHT*/
    .fw-bold {
        font-weight: bold;
    }

    .fw-bolder {
        font-weight: bolder;
    }

    .fw-normal {
        font-weight: 400;
    }

    .fw-light {
        font-weight: 300;
    }

    .txt-underline {
        text-decoration: underline;
    }

    /*--------------------------LINE HEIGHT*/
    .lh-1 {
        line-height: 1;
    }

    .lh-sm {
        line-height: 1.2;
    }

    /*------------------------------WIDTH-*/
    .w-1
    {
        width: 1px;
    }

    .w-25
    {
        width: 25%;
    }

    .w-50
    {
        width: 50%;
    }

    .w-100
    {
        width: 100%;
    }

    .w-250
    {
        width: 250px;
    }

    .w-350
    {
        width: 350px;
    }

    /*--------------------------VERTICAL ALIGN-*/
    .align-baseline {
        vertical-align: baseline;
    }

    .align-top {
        vertical-align: top;
    }

    .align-middle {
        vertical-align: middle;
    }

    .align-bottom {
        vertical-align: bottom;
    }

    .align-text-top {
        vertical-align: text-top;
    }

    .align-text-bottom {
        vertical-align: text-bottom;
    }


    /*----------------------------------TEXT-*/
    .text-nowrap{
        white-space: nowrap;
    }
    
    .text-muted
    {
        color: #9f9f9f;
    }

    .text-green
    {
        color: green;
    }

    .text-blue
    {
        color: blue;
    }

    .text-red
    {
        color: red;
    }


    /*---------------------------------BACKGROUND*/
    .bg-grey
    {
        background-color: #c0bebe;
    }

    /*----------------------------------TABLE-*/
    table
    {        
        border-collapse: collapse;
        border-spacing: 0; 
        font-size: 1rem;
        width: 100%;
    }

    td, th {        
        padding: .25rem;
    }

    th {
        background: #e2e2e2;
    }     
    
    @media print {
        table {
            border-collapse: collapse;
            border-spacing: 0; 
           /* border-collapse: unset;*/
        }
    }

</style> 
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
</head>
<body>
    <header>
        @yield('cabecera')        
    </header>   
    <main>
        @yield('contenido')
    </main>  
    <script type="text/javascript">
        window.onload = function() { window.print(); }
        window.onafterprint = function(){ window.close(); }
    </script>
</body>
</html>