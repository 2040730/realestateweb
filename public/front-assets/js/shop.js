$(document).ready(function(){
    $('#view-stone').click(function(){
        $('#gemstones').css("height", "500px");
        $('#gemstones').css("overflow-y", "scroll");
        $('#view-stone').text("View Less Stones");
        $('#view-stone').addClass("less-btn");

    });
    $('.less-btn').click(function(){
        $('#gemstones').css("height", "270px !important");
        // $('#view-stone').removeClass("less-btn");
    });






// mobile filter open

    $('.mobile-filter').click(function(){
        $('.sidebar').css("left", "0");
        

    });
    $('.fa-xmark').click(function(){
        $('.sidebar').css("left", "-100%");
    });
    
});


