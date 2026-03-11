/*loading*/

const setFillHeight = () => {
	const vh = window.innerHeight * 0.01;
	document.documentElement.style.setProperty('--vh', `${vh}px`);
}
let vw = window.innerWidth;
window.addEventListener('resize', () => {
	if (vw === window.innerWidth) {
		return;
	}
	vw = window.innerWidth;
	setFillHeight();
});
setFillHeight();





/*scroll*/

$(function() {
	var headerHight = 100
	$('a[href^="#"]').click(function() {
		var speed = 500
		var href = $(this).attr('href')
		var target = $(href == '#' || href == '' ? 'html' : href)
		var position = target.offset().top - headerHight
		$('html, body').animate({ scrollTop: position }, speed, 'swing')
		return false
	})
})





/*matchHeight*/
/*
$(function() {
	$('.child').matchHeight();
})
*/





/*toggle*/

$(function(){
	$('.column_more').click(function(){
		$(this).toggleClass('active');
		$(this).next().slideToggle(300);
	});
});

$(function(){
	$('.pickup_more').click(function(){
		$(this).toggleClass('active');
		$(this).next().slideToggle(300);
	});
});


/*slick*/


$(function(){
	$('.sliders').slick({
		// 自動再生有効化
		autoplay: true, // 自動再生
		autoplaySpeed: 3000, // 自動再生の間隔（ミリ秒）
		dots: false, // ドットナビゲーションの表示
		arrows: false, // 矢印ナビゲーションの表示
		pauseOnFocus: false,
		pauseOnHover: false,
		pauseOnDotsHover: false,
		speed: 1000,
		infinite: false
	});

	$('.slider_images').slick({
		autoplay: true,
		autoplaySpeed: 0, // 待ち時間0
		speed: 2000, // スクロール速度
		cssEase: "linear", // アニメーションを等速に
		pauseOnFocus: false,
		pauseOnHover: false,
		swipe: false,
		arrows: false,
		variableWidth: true,
		pauseOnFocus: false,
		pauseOnHover: false,
		pauseOnDotsHover: false
	});

	$('.slick__images').slick({
		// autoplay: true,
		// autoplaySpeed: 1500,
		pauseOnFocus: false,
		pauseOnHover: false,
		arrows: false, // 矢印ナビゲーションの表示
		speed: 1000,
		autoplay: true, // 自動再生
		autoplaySpeed: 3000, // 自動再生の間隔（ミリ秒）
		variableWidth: true,
		pauseOnFocus: false,
		pauseOnHover: false,
		pauseOnDotsHover: false
	});

	$('.regular').slick({
		// 自動再生有効化
		autoplay: true, // 自動再生
		autoplaySpeed: 5000, // 自動再生の間隔（ミリ秒）
		dots: false, // ドットナビゲーションの表示
		arrows: false, // 矢印ナビゲーションの表示
		pauseOnFocus: false,
		pauseOnHover: false,
		pauseOnDotsHover: false,
		speed: 1000,
		dots: true, // ドットインジケーターの表示
		dotsClass: 'slick-dots', // dotsデフォルトのクラス名からdots-wrapに変更
		pauseOnFocus: false,
		pauseOnHover: false,
		pauseOnDotsHover: false
	});

	$('.regular_bottom').slick({
		// 自動再生有効化
		autoplay: true, // 自動再生
		autoplaySpeed: 5000, // 自動再生の間隔（ミリ秒）
		dots: false, // ドットナビゲーションの表示
		arrows: false, // 矢印ナビゲーションの表示
		pauseOnFocus: false,
		pauseOnHover: false,
		pauseOnDotsHover: false,
		speed: 1000,
		dots: true, // ドットインジケーターの表示
		dotsClass: 'slick-dots', // dotsデフォルトのクラス名からdots-wrapに変更
		pauseOnFocus: false,
		pauseOnHover: false,
		pauseOnDotsHover: false
	});

	$('.sliders_block').slick({
		// 自動再生有効化
		autoplay: true, // 自動再生
		autoplaySpeed: 5000, // 自動再生の間隔（ミリ秒）
		dots: false, // ドットナビゲーションの表示
		arrows: false, // 矢印ナビゲーションの表示
		variableWidth: true,
		pauseOnFocus: false,
		pauseOnHover: false,
		pauseOnDotsHover: false,
		speed: 1000,
		infinite: false
	});
});





$(function(){
  // .js-accordion_titleをクリックすると
  $('.js-open').click(function(){ 
    // クリックした次の要素を展開
    $(this).next('.pricearea__reply').slideToggle();
    // 展開するときjs-accordion_titleクラスにopenクラスを追加してアイコンを回転
    $(this).toggleClass("open");
  });
  // 閉じるボタンが押されたとき
  $('.pricearea_close').click(function () {
    //クリックされたa.close_btnの親要素.accordion_innerを閉じる。
    $(this).parents('.pricearea__reply').slideUp();
    //クリックされたa.close_btnの親要素.accordion_innerの前要素にopenクラスがなければ追加し、あれば削除する。
    $(this).parents('.pricearea__reply').prev().toggleClass("open");
  });
});





$(function(){
  // .js-accordion_titleをクリックすると
  $('.js-open_2').click(function(){ 
    // クリックした次の要素を展開
    $(this).next('.pricearea__reply').slideToggle();
    // 展開するときjs-accordion_titleクラスにopenクラスを追加してアイコンを回転
    $(this).toggleClass("open");
  });
  // 閉じるボタンが押されたとき
  $('.pricearea_close').click(function () {
    //クリックされたa.close_btnの親要素.accordion_innerを閉じる。
    $(this).parents('.pricearea__reply').slideUp();
    //クリックされたa.close_btnの親要素.accordion_innerの前要素にopenクラスがなければ追加し、あれば削除する。
    $(this).parents('.pricearea__reply').prev().toggleClass("open");
  });
});




document.querySelectorAll('.thumb').forEach(function(element) {
  element.addEventListener('click', function() {
    var youtubeId = this.getAttribute('data-videoId');
    var player = new YT.Player('player', {
      height: '100%',
      width: '100%',
      playerVars: {
        autoplay: 1,
        rel: 0,
        playsinline: 1
      },
      events: {
          onReady: onPlayerReady
      },
      videoId: youtubeId
    });
    document.querySelectorAll('.thumb').forEach(function(movie) {
      movie.style.display = 'none';
    });
  });
  function onPlayerReady(div) {
    div.target.mute();
    div.target.playVideo()
  }
});

$(function () {
  $('.pricearea_close').on('click', function () {
    $('.js-open_2').addClass('open');
  });
});