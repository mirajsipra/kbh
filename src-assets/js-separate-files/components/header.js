var body = document.querySelector("body");
let siteHeader = document.querySelector('header.site-header');

setHeaderHeight();

function getHeaderHeight() {
  var headerHeight = siteHeader.offsetHeight;
  return headerHeight;
}

function setHeaderHeight() {
  var headerHeight = getHeaderHeight();
  document.documentElement.style
    .setProperty('--header-height', headerHeight + 'px');
}

window.addEventListener('load', function (e) {
  setHeaderHeight();
});

window.addEventListener('resize', function (e) {
  setHeaderHeight();
});

var siteNavigation = document.getElementById('siteNavigation');
siteNavigation.addEventListener('show.bs.collapse', function () {
  body.classList.add("overflow-stopped");
  body.classList.add("menu-opened");
})

siteNavigation.addEventListener('hide.bs.collapse', function () {
  body.classList.remove("overflow-stopped");
  body.classList.remove("menu-opened");
});

function handleScroll() {
  const scrollPosition = window.scrollY;
  const body = document.body;
  if (scrollPosition > 0) {
    body.classList.add("is-scrolling");
  } else {
    body.classList.remove("is-scrolling");
  }
}

window.addEventListener('scroll', handleScroll);
handleScroll();
