$(function(){

function loadSlides(id){
    $.post("load_slides.php",{tab_id:id},function(data){
        $("#sliderContent").html(data);
        slider();
    });
}

function slider(){
    let i=0;
    let slides=$(".slide");

    function show(i){
        slides.hide().eq(i).show();
        $("#mainImage").attr("src","assets/images/"+slides.eq(i).data("img"));
    }

    show(i);

    $("#next").click(()=>{ i=(i+1)%slides.length; show(i); });
    $("#prev").click(()=>{ i=(i-1+slides.length)%slides.length; show(i); });
}

$(".nav-link").click(function(){
    $(".nav-link").removeClass("active");
    $(this).addClass("active");
    loadSlides($(this).data("id"));
});

loadSlides($(".nav-link.active").data("id"));

});