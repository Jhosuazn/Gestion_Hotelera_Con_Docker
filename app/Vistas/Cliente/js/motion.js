/*=============================================
=============================================
  MOVIMIENTO — HOTEL PORTOBELO
  ---------------------------------------------
  Animaciones de entrada al bajar, contadores,
  inclinación 3D de tarjetas, parallax suave del
  puntero, barra de progreso y pantalla de carga.

  · No depende de jQuery.
  · Todo va protegido: si algo falla, el
    contenido se muestra igual.
=============================================
============================================*/

(function(){

	"use strict";

	var doc = document;
	var root = doc.documentElement;
	var scriptActual = doc.currentScript;

	/* Marca para el script de seguridad del <head>:
	   si esto no se ejecuta, el <head> quita .motion-ready
	   y todo el contenido se ve normalmente. */
	window.__motionInit = true;

	var reduce = false;
	try{
		reduce = !!(window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches);
	}catch(e){ reduce = false; }

	function closest(el, sel){
		while(el && el.nodeType === 1){
			if(el.matches && el.matches(sel)){ return el; }
			el = el.parentNode;
		}
		return null;
	}

	/*---------------------------------------------
	1. REVELADO AL BAJAR
	---------------------------------------------*/

	function initReveal(){

		var items = doc.querySelectorAll("[data-reveal]");
		if(!items.length){ return; }

		if(reduce || !("IntersectionObserver" in window)){
			for(var r=0;r<items.length;r++){ items[r].classList.add("is-in"); }
			return;
		}

		/* Retardo escalonado entre elementos hermanos */
		for(var i=0;i<items.length;i++){

			var el = items[i];
			var parent = el.parentNode;
			var idx = 0;

			if(parent){
				var sibs = parent.querySelectorAll("[data-reveal]");
				for(var j=0;j<sibs.length;j++){
					if(sibs[j] === el){ idx = j; break; }
				}
			}
			if(idx > 7){ idx = 7; }

			try{ el.style.setProperty("--reveal-delay", (idx * 85) + "ms"); }catch(e){}
		}

		var io = new IntersectionObserver(function(entries){
			for(var k=0;k<entries.length;k++){
				if(entries[k].isIntersecting){
					entries[k].target.classList.add("is-in");
					io.unobserve(entries[k].target);
				}
			}
		}, { rootMargin:"0px 0px -8% 0px", threshold:0 });

		for(var m=0;m<items.length;m++){ io.observe(items[m]); }

		/* Red de seguridad: lo que ya está en pantalla se muestra igual */
		setTimeout(function(){
			for(var n=0;n<items.length;n++){
				var it = items[n];
				if(it.classList.contains("is-in")){ continue; }
				var box = it.getBoundingClientRect();
				if(box.top < window.innerHeight && box.bottom > 0){ it.classList.add("is-in"); }
			}
		}, 5000);
	}


	/*---------------------------------------------
	2. CONTADORES
	---------------------------------------------*/

	function animateCount(el){

		var target = parseFloat(el.getAttribute("data-count")) || 0;
		var dur = 1800;
		var start = null;
		var done = false;

		function frame(ts){
			if(done){ return; }
			if(start === null){ start = ts; }
			var p = Math.min((ts - start) / dur, 1);
			var eased = 1 - Math.pow(1 - p, 4);
			el.textContent = Math.round(target * eased).toString();
			if(p < 1){ window.requestAnimationFrame(frame); }
			else{ done = true; }
		}

		window.requestAnimationFrame(frame);

		/* Si el navegador frena las animaciones (pestaña en segundo plano),
		   el número final se escribe igual y ya no se sobreescribe. */
		window.setTimeout(function(){
			done = true;
			el.textContent = Math.round(target).toString();
		}, dur + 300);
	}

	function initCounters(){

		var nums = doc.querySelectorAll("[data-count]");
		if(!nums.length){ return; }

		if(reduce || !("IntersectionObserver" in window)){
			for(var i=0;i<nums.length;i++){ nums[i].textContent = nums[i].getAttribute("data-count"); }
			return;
		}

		var io = new IntersectionObserver(function(entries){
			for(var k=0;k<entries.length;k++){
				if(entries[k].isIntersecting){
					animateCount(entries[k].target);
					io.unobserve(entries[k].target);
				}
			}
		}, { threshold:0.35 });

		for(var m=0;m<nums.length;m++){ io.observe(nums[m]); }
	}


	/*---------------------------------------------
	3. BARRA DE PROGRESO + HEADER
	---------------------------------------------*/

	function initScrollUI(){

		var header = doc.querySelector("body > header");
		var bar = doc.querySelector(".scroll-progress span");
		var pending = false;

		function update(){

			pending = false;

			var y = window.pageYOffset || root.scrollTop || 0;

			if(header){
				if(y > 24){ header.classList.add("is-scrolled"); }
				else{ header.classList.remove("is-scrolled"); }
			}

			if(bar){
				var total = root.scrollHeight - window.innerHeight;
				var pct = total > 0 ? (y / total) * 100 : 0;
				bar.style.width = pct.toFixed(2) + "%";
			}
		}

		function onScroll(){
			if(!pending){
				pending = true;
				window.requestAnimationFrame(update);
			}
		}

		window.addEventListener("scroll", onScroll, { passive:true });
		window.addEventListener("resize", onScroll);
		update();
	}


	/*---------------------------------------------
	4. INCLINACIÓN 3D DE TARJETAS
	---------------------------------------------*/

	function initTilt(){

		if(reduce){ return; }
		try{
			if(!window.matchMedia("(hover:hover) and (min-width:993px)").matches){ return; }
		}catch(e){ return; }

		var cards = doc.querySelectorAll("[data-tilt]");

		for(var i=0;i<cards.length;i++){

			(function(card){

				var lift = 10;

				function move(ev){
					var box = card.getBoundingClientRect();
					if(!box.width || !box.height){ return; }
					var px = (ev.clientX - box.left) / box.width;
					var py = (ev.clientY - box.top) / box.height;
					var rx = (0.5 - py) * 8;
					var ry = (px - 0.5) * 10;
					card.style.transform =
						"perspective(1100px) translateY(-" + lift + "px) " +
						"rotateX(" + rx.toFixed(2) + "deg) rotateY(" + ry.toFixed(2) + "deg)";
				}

				function leave(){ card.style.transform = ""; }

				card.addEventListener("mousemove", move);
				card.addEventListener("mouseleave", leave);
			})(cards[i]);
		}
	}


	/*---------------------------------------------
	5. PARALLAX SUAVE DEL PUNTERO (auroras)
	---------------------------------------------*/

	function initPointerParallax(){

		if(reduce){ return; }
		try{
			if(!window.matchMedia("(hover:hover) and (min-width:993px)").matches){ return; }
		}catch(e){ return; }

		var orbs = doc.querySelectorAll(".hero-aurora span, .ambient .orb");
		if(!orbs.length){ return; }

		var tx = 0, ty = 0, cx = 0, cy = 0, running = false;

		function loop(){
			cx += (tx - cx) * 0.06;
			cy += (ty - cy) * 0.06;

			for(var i=0;i<orbs.length;i++){
				var depth = (i % 3 + 1) * 15;
				orbs[i].style.marginLeft = (cx * depth).toFixed(1) + "px";
				orbs[i].style.marginTop = (cy * depth).toFixed(1) + "px";
			}

			if(Math.abs(cx - tx) > 0.002 || Math.abs(cy - ty) > 0.002){
				window.requestAnimationFrame(loop);
			}else{
				running = false;
			}
		}

		doc.addEventListener("mousemove", function(ev){
			tx = (ev.clientX / window.innerWidth - 0.5) * 2;
			ty = (ev.clientY / window.innerHeight - 0.5) * 2;
			if(!running){
				running = true;
				window.requestAnimationFrame(loop);
			}
		}, { passive:true });
	}


	/*---------------------------------------------
	6. PANTALLA DE CARGA
	---------------------------------------------*/

	function initPreloader(){

		var pre = doc.querySelector(".preloader");
		if(!pre){ return; }

		var closed = false;

		function close(){
			if(closed){ return; }
			closed = true;
			pre.classList.add("is-done");
			setTimeout(function(){
				if(pre.parentNode){ pre.parentNode.removeChild(pre); }
			}, 800);
		}

		if(doc.readyState === "complete"){ setTimeout(close, 450); }
		else{ window.addEventListener("load", function(){ setTimeout(close, 450); }); }

		/* Nunca más de 2,5 s en pantalla */
		setTimeout(close, 2500);
	}


	/*---------------------------------------------
	7. AVATARES ROTOS
	   Si la foto de un huésped ya no existe (por
	   ejemplo enlaces viejos de Google o Facebook),
	   se pone el avatar del tema en su lugar.
	---------------------------------------------*/

	function initAvatares(){

		var base = "";

		try{
			if(scriptActual && scriptActual.src){
				base = new URL("../img/usuarios/default/default.png", scriptActual.src).href;
			}
		}catch(e){ base = ""; }

		if(!base){ return; }

		var imgs = doc.querySelectorAll("img.rounded-circle, .imgPerfil img, .testimonios img");

		for(var i=0;i<imgs.length;i++){

			(function(img){

				function reponer(){
					if(img.getAttribute("data-avatar-ok") === "1"){ return; }
					img.setAttribute("data-avatar-ok", "1");
					img.src = base;
				}

				img.addEventListener("error", reponer);

				if(img.complete && img.naturalWidth === 0 && img.getAttribute("src")){ reponer(); }

			})(imgs[i]);
		}
	}


	/*---------------------------------------------
	8. ARRANQUE
	---------------------------------------------*/

	function start(){
		try{ initPreloader(); }catch(e){}
		try{ initReveal(); }catch(e){}
		try{ initCounters(); }catch(e){}
		try{ initScrollUI(); }catch(e){}
		try{ initTilt(); }catch(e){}
		try{ initPointerParallax(); }catch(e){}
		try{ initAvatares(); }catch(e){}
	}

	if(doc.readyState === "loading"){
		doc.addEventListener("DOMContentLoaded", start);
	}else{
		start();
	}

})();
