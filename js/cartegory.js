// ------------Menu-item----------------
const toP = document.querySelector(".top");
window.addEventListener("scroll", function(){
    const x = this.pageYOffset;
    if(x > 1){
        toP.classList.add("active")
    }
    else{
        toP.classList.remove("active")
    }
})

// ------------Menu-SLIDERBAR-CARTEGORY----------------
const itemsliderbar = document.querySelectorAll(".cartegory-left-li > a");
itemsliderbar.forEach(function(link){
    link.addEventListener("click", function(e){
        e.preventDefault();
        const parentLi = this.parentElement;
        parentLi.classList.toggle("block");
        console.log("Clicked", this.innerText);

    });
});
