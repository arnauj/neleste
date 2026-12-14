


$('.btn-info').click(function(){
    if($(this).hasClass('pulsado'))
    {
        $(this).removeClass('pulsado');

        $(this).html('Mostrar Opcionales');


        $('#opcionales').hide('fast');
    }
    else
    {
        $(this).addClass('pulsado');

        $(this).html('Ocultar Opcionales');

        $('#opcionales').show('fast');
        
    }
});


$('#formulario').submit(function( event ) {

    var formData = new FormData(this);

    $.ajax({
         method: 'POST'
        ,url: '/boletines/index.php'
        ,data: formData
        ,cache: false
        ,contentType: false
        ,processData: false
        ,beforeSend: function (objeto) {
            $("#cargando").show();
        }
        ,success: function(data){
            if(data.error)
            {   
                $('.errores').show();


                $('label').css('color','#212529');
                jQuery.each(data.lista_errores, function(i, val) {
                    $('#'+i).parent().children('label').css('color','#ff0000');
                });

            }
            else
            {
                $('label').css('color','#212529');

            }
            $('.errores').html(data.descripcion);
            console.log(data);
            $('#cargando').hide();
        }
    });


    event.preventDefault();
    return false;

});