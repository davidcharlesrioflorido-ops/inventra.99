document.addEventListener("DOMContentLoaded",()=>{

let s=document.getElementById("search");

if(s){
s.addEventListener("keyup",()=>{
let v=s.value.toLowerCase();
document.querySelectorAll(".card").forEach(c=>{
c.style.display=c.innerText.toLowerCase().includes(v)?"inline-block":"none";
});
});
}

});

function updateStock(id, type){
    fetch("update_stock.php", {
        method:"POST",
        headers:{
            "Content-Type":"application/x-www-form-urlencoded"
        },
        body:"id="+id+"&type="+type
    })
    .then(res => res.text())
    .then(data => {

        if(data.trim() === "success"){

            let el = document.getElementById("qty"+id);
            let val = parseInt(el.innerText);

            if(type=="add"){
                el.innerText = val + 1;
            } 
            else if(type=="minus" && val > 0){
                el.innerText = val - 1;
            }

        } else {
            console.log(data);
            alert("Hindi na-save sa database");
        }

    });
}