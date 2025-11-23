navbar = document.querySelector('.header .navbar');

document.querySelector('#menu').onclick = () => {
    navbar.classList.toggle('active');
    //profile.classList.remove('active');
}

$(document).ready(function () {
    $('#btn2').click(function () {
        $('.extra').show();
        $('#btn2').hide();
        $('#btn3').show();
    });
    $('#btn3').click(function () {
        $('.extra1').show();
        $('#btn4').show();
        $('#btn3').hide();
    });
    $('#btn4').click(function () {
        $('.extra').hide();
        $('.extra1').hide();
        $('#btn4').hide();
        $('#btn2').show();
    })
});

var product_id = document.getElementsByClassName("orderbtn");
for(var i=0;i<product_id.length;i++){
    product_id[i].addEventListener("click",function(event){
        var target = event.target;
        var id = target.getAttribute("data-id");
        var xml = new XMLHttpRequest();
        xml.onreadystatechange = function(){
            if(this.readyState == 4 && this.status == 200){
                var data = JSON.parse(this.responseText);
                target.innerHTML = data.in_cart;
                
            }
        }
        xml.open("GET","connect.php?id="+id,true);
        xml.send();
    })
}

