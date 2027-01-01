(function(){
'use strict';
var menuToggle=document.querySelector('.menu-toggle');
var primaryNav=document.querySelector('.primary-navigation');
if(menuToggle&&primaryNav){menuToggle.addEventListener('click',function(){var open=primaryNav.classList.toggle('is-open');menuToggle.setAttribute('aria-expanded',open?'true':'false');});}
var modeToggle=document.querySelector('.theme-mode-toggle');
if(modeToggle){modeToggle.addEventListener('click',function(){document.body.classList.toggle('dark-mode');modeToggle.setAttribute('aria-pressed',document.body.classList.contains('dark-mode')?'true':'false');});}
var scrollButton=document.querySelector('.scroll-to-top');
if(scrollButton){window.addEventListener('scroll',function(){scrollButton.classList.toggle('is-visible',window.scrollY>350);});scrollButton.addEventListener('click',function(){window.scrollTo({top:0,behavior:'smooth'});});}
}());
