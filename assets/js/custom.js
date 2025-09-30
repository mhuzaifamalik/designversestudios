 

new WOW().init();


$(".clickbutton").click(function() {
        $('.floatbutton').toggleClass("active");
        //$('.crossplus').toggleClass("rotate");
});

let ip;
let ip_value;
$(".telephone, .telephone_fot, .telephone_order, .telephone_float").intlTelInput({
 
  geoIpLookup: function (callback) {
    $.get("https://ipinfo.io", function () {}, "jsonp").always(function (resp) {
      var countryCode = resp && resp.country ? resp.country : "";
      callback(countryCode);
      ip = resp.ip;
    });
  },
  initialCountry: "auto",
  nationalMode: true,
  separateDialCode: true,
});
setTimeout(function () {
  $('input[name="pc"]').val($(".iti__selected-dial-code").text());
  $('input[name="cip"]').val(ip);
 
  $('input[name="ctry"]').val(
    $(".iti__country-list .iti__country.iti__active .iti__country-name").text()
  );

  
}, 3000);

$("body").delegate(".iti__country", "click", function () {
  
  $('input[name="pc"]').val($(this).find(".iti__dial-code").text());
  var oldString2 = $(this).closest(".iti__flag-container").find(".iti__selected-flag").attr("title").toUpperCase();
  var newString12 = oldString2.split(":", 1)[0];
  $('input[name="ctry"]').val(newString12);
});






//Tabs Box
  

function enableContextMenu(aggressive = false) { 
void(document.ondragstart=null); 
void(document.onselectstart=null); 
void(document.onclick=null); 
void(document.onmousedown=null); 
void(document.onmouseup=null); 
void(document.body.oncontextmenu=null); 
enableRightClickLight(document); 
if (aggressive) { 
  enableRightClick(document); 
  removeContextMenuOnAll("body"); 
  removeContextMenuOnAll("img"); 
  removeContextMenuOnAll("td"); 
  } } 

function removeContextMenuOnAll(tagName) { 
var elements = document.getElementsByTagName(tagName); 
  for (var i = 0; i < elements.length; i++) { 
    enableRightClick(elements[i]); 
  } 
} 

function enableRightClickLight(el) { 
  el || (el = document); 
  el.addEventListener("contextmenu", bringBackDefault, true); 
} 

function enableRightClick(el) { 
  el || (el = document); 
  el.addEventListener("contextmenu", bringBackDefault, true); 
  el.addEventListener("dragstart", bringBackDefault, true); 
  el.addEventListener("selectstart", bringBackDefault, true); 
  el.addEventListener("click", bringBackDefault, true); 
  el.addEventListener("mousedown", bringBackDefault, true); 
  el.addEventListener("mouseup", bringBackDefault, true); 
} 

function restoreRightClick(el) { 
  el || (el = document); 
  el.removeEventListener("contextmenu", bringBackDefault, true); 
  el.removeEventListener("dragstart", bringBackDefault, true); 
  el.removeEventListener("selectstart", bringBackDefault, true); 
  el.removeEventListener("click", bringBackDefault, true); 
  el.removeEventListener("mousedown", bringBackDefault, true); 
  el.removeEventListener("mouseup", bringBackDefault, true); 
} 
function bringBackDefault(event) {
  event.returnValue = true; 
  (typeof event.stopPropagation === 'function') && 
  event.stopPropagation(); 
  (typeof event.cancelBubble === 'function') && 
  event.cancelBubble(); 
} 

enableContextMenu();


function getURLParameter(name) {
    return decodeURIComponent((new RegExp('[?|&]' + name + '=' + '([^&;]+?)(&|#|;|$)').exec(location.search) || [null, ''])[1].replace(/\+/g, '%20')) || null;
}

var val = getURLParameter('pack');
// $('#packages').val(val);  



$('#inner-packages option:eq(' + val + ')').prop('selected', true);


// When the user scrolls the page, execute myFunction
//window.onscroll = function() {myFunction()};

// Get the header
var header = document.getElementById("as-header");

// Get the offset position of the navbar
var sticky = header.offsetTop;

// Add the sticky class to the header when you reach its scroll position. Remove "sticky" when you leave the scroll position
function myFunction() {
  if (window.pageYOffset > sticky) {
    header.classList.add("fixed-header");
  } else {
    header.classList.remove("fixed-header");
  }
}
window.onscroll = function() {
	myFunction();
if ($('#process-animate').visible(true)) {
  $('#process-animate').addClass('animate-true');
} else {
   $('#process-animate').removeClass('animate-true');
}
};









