<?php if ($page != 'calendar.php') { ?>
<!-- jQuery -->
<script src="js/jquery-3.5.1.min.js"></script>
<!-- Bootstrap Core JavaScript -->
<script src="js/bootstrap.min.js"></script>
<?php } ?>
<?php if ($page == 'index.php') { ?>
<script> 
$('.video-section-title-mini a, .video-sect-back-mini a').on('click', function(e){
    e.preventDefault();
    e.stopPropagation();
    $('.video-section').find('.video-bg').css('background-image','url('+ $(this).attr("data-big-image") +')');
    $('.video-section').find('.video-title h3 a').text($(this).attr("data-video-title"));
    $('.video-section .video-bg, .video-section .video-link').fadeIn();
    $('.video-section').find('.video-wrap iframe').attr('src', $(this).attr("data-video-url"));
});

$('.video-play').on('click', function(e) {
    e.preventDefault();
    $(".video-wrap iframe")[0].src += "?&autoplay=1";
    jQuery('.video-section .video-bg, .video-section .video-link').fadeOut('400');
});

$('.text-section-title-mini a, .text-sect-back-mini a').on('click', function(e){
    e.preventDefault();
    e.stopPropagation();
	$("#text-show").hide();$("#text-show1").hide();
	$("#text-show2").show();
    //$('.text-section').find('.text-bg').css('background-image','url('+ $(this).attr("data-big-image") +')');
    //$('.text-section').find('.text-title h3 a').text($(this).attr("data-text-title"));
	$("#text-test-title").text($(this).attr("data-text-title"));
	$("#text-test-desc").text($(this).attr("data-big-image"));
	//$('.text-section').find('.text-bg h5').text($(this).attr("data-text-desc"));
    $('.text-section .text-bg, .text-section .text-link').fadeIn();
    $('.text-section').find('.text-wrap iframe').attr('src', $(this).attr("data-text-url"));
});

$('.text-play').on('click', function(e) {
    e.preventDefault();
    $(".text-wrap iframe")[0].src += "?&autoplay=1";
    jQuery('.text-section .text-bg, .text-section .text-link').fadeOut('400');
});
</script>
<?php } ?>
<?php if ($page == 'calendar.php') { ?>
<script src="js/jquery.min.js"></script>
<!-- Bootstrap Core JavaScript -->
<script src="js/bootstrap.min.js"></script><link rel="stylesheet" href="js/fancybox/jquery.fancybox.css" media="screen">
<script src="js/fancybox/jquery.fancybox.js"></script> 
<script type="text/jscript">
$(document).ready(function(){
    //FANCYBOX
    //https://github.com/fancyapps/fancyBox
    $(".fancybox").fancybox({
        closeEffect: "none"
    });
});
</script>
<?php } ?>