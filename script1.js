navbar = document.querySelector('.header .navbar');

document.querySelector('#menu').onclick = () => {
    navbar.classList.toggle('active');
    //profile.classList.remove('active');
}

/*profile = document.querySelector('.header .profile');

document.querySelector('#user-btn').onclick = () => {
    profile.classList.toggle('active');
    navbar.classList.remove('active');
}*/

window.onscroll = () => {
    navbar.classList.remove('active');
    //profile.classList.remove('active');
}


var swiper = new Swiper(".blog-row", {
    spaceBetween: 30,
    centeredSlides: true,
    autoplay: {
        delay: 5500,
        disableOnInteraction: false,
    },
    pagination: {
        el: ".swiper-pagination",
        clickable: true,
    },
    breakpoints: {
        0: {
            slidesPerView: 1,
        },
        768: {
            slidesPerView: 2,
        },
        1024: {
            slidesPerView: 3,
        },
    },
});

const body1 = document.body;
const progressBar1 = document.querySelector('.progress-bar');

const updateProgress1 = () => {
    let scrollPos =
        (window.scrollY / (body1.scrollHeight - window.innerHeight)) * 100;
    progressBar1.style.width = `${scrollPos}%`;
    requestAnimationFrame(updateProgress1);
};
updateProgress1()

var remove = document.getElementsByClassName("remove");
for(var i=0 ; i<remove.length ; i++){
    remove[i].addEventListener("click",function(event){
        var target = event.target;
        var cart_id = target.getAttribute("data-id");
        var xml = new XMLHttpRequest();
        xml.onreadystatechange = function(){
            if(this.readyState == 4 && this.status == 200){
                target.innerHTML = this.responseText;
                target.style.opacity = .3;
            }
        }
        xml.open("GET","connect.php?cart_id="+cart_id,true);
        xml.send();
    })
}
