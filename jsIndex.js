function scrollToAbout(){
  document.getElementById("about").scrollIntoView();
}

window.addEventListener("scroll",function(){
  let cards=document.querySelectorAll(".card");
  let trigger=window.innerHeight*0.8;
  cards.forEach(card=>{
    let top=card.getBoundingClientRect().top;
    if(top<trigger){
      card.classList.add("show");
    }
  });
});