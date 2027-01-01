(function(){
'use strict';
var storageKey='novels-mag-theme-mode';
var modeToggle=document.querySelector('.theme-mode-toggle');
var savedMode=null;
try{savedMode=window.localStorage.getItem(storageKey);}catch(error){}
var defaultMode=(window.NovelsMagTheme&&window.NovelsMagTheme.defaultMode)||'system';
var mode=(savedMode==='light'||savedMode==='dark')?savedMode:defaultMode;
function applyMode(value){
 var dark=value==='dark'||(value==='system'&&window.matchMedia&&window.matchMedia('(prefers-color-scheme: dark)').matches);
 document.body.classList.toggle('dark-mode',!!dark);
 if(modeToggle){modeToggle.setAttribute('aria-pressed',dark?'true':'false');modeToggle.setAttribute('aria-label',dark?'Switch to light mode':'Switch to dark mode');}
}
applyMode(mode);
if(modeToggle){modeToggle.addEventListener('click',function(){
 mode=document.body.classList.contains('dark-mode')?'light':'dark';
 try{window.localStorage.setItem(storageKey,mode);}catch(error){}
 applyMode(mode);
});}
if(mode==='system'&&window.matchMedia){
 var media=window.matchMedia('(prefers-color-scheme: dark)');
 if(media.addEventListener){media.addEventListener('change',function(){if(!savedMode)applyMode('system');});}
}
var pageLoader=document.querySelector('.nm-page-loader');
if(pageLoader){window.addEventListener('load',function(){window.setTimeout(function(){pageLoader.classList.add('is-hidden');},120);});}
var menuToggle=document.querySelector('.menu-toggle');
var primaryNav=document.querySelector('.primary-navigation');
if(menuToggle&&primaryNav){menuToggle.addEventListener('click',function(){var open=primaryNav.classList.toggle('is-open');menuToggle.setAttribute('aria-expanded',open?'true':'false');});}
var scrollButton=document.querySelector('.scroll-to-top');
if(scrollButton){window.addEventListener('scroll',function(){scrollButton.classList.toggle('is-visible',window.scrollY>350);});scrollButton.addEventListener('click',function(){window.scrollTo({top:0,behavior:'smooth'});});}
}());