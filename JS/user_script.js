//////////////////////////////////////////////////
//              Hamburger Menu                  //
//////////////////////////////////////////////////

const mainMenu = document.querySelector('.mainMenu');
const closeMenu = document.querySelector('.closeMenu');
const Bar = document.querySelector('.Bar');
const menu_items = document.querySelectorAll('.head #Home .mainMenu li a');


Bar.addEventListener('click', show);
closeMenu.addEventListener('click', close);

// close menu when you click on a menu item
menu_items.forEach(item => {
    item.addEventListener('click', function () {
        close();
    })
})

function show() {
    mainMenu.style.display = 'flex';
    mainMenu.style.top = '0';
}
function close() {
    mainMenu.style.top = '-100%';
}



//////////////////////////////////////////////////
//                 User Profile                 //
//////////////////////////////////////////////////


let profile = document.querySelector('.head #Home .profile');

document.querySelector('#user-btn').onclick = () =>{
   profile.classList.toggle('inactive');
}


window.onscroll=()=>{
   profile.classList.add('inactive');
}



//////////////////////////////////////////////////
//                    Images cahnge             //
//////////////////////////////////////////////////

let mainImage = document.querySelector('.more-details .image-container .main-image img');
let subImages = document.querySelectorAll('.more-details .image-container .sub-image img');

subImages.forEach(images =>{
   images.onclick = () =>{
      src = images.getAttribute('src');
      mainImage.src = src;
   }
});