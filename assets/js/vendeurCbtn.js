const btnModif1 = document.getElementById("modif1");
const btnModif2 = document.getElementById("modif2");
const pseudo = document.getElementById("pseudo");
const inputName = document.getElementById("displayName");

btnModif1.addEventListener('click', () => {

    console.log("yay im coming here");
    
    pseudo.style.display = "none";
    inputName.style.display = "inline";
    btnModif2.style.display = "inline";
    btnModif1.style.display = "none";
});

btnModif2.addEventListener('click', () => {

    

});



const btnModif3 = document.getElementById("modif3");
const btnModif4 = document.getElementById("modif4");
const prenom = document.getElementById("prenom");
const inputPrenom = document.getElementById("displayPrenom");

btnModif3.addEventListener('click', () => {

    console.log("yay im coming here agaaaain");
    
    prenom.style.display = "none";
    inputPrenom.style.display = "inline";
    btnModif4.style.display = "inline";
    btnModif3.style.display = "none";

});



const btnModif5 = document.getElementById("modif5");
const btnModif6 = document.getElementById("modif6");
const email = document.getElementById("email");
const inputEmail = document.getElementById("displayEmail");

btnModif5.addEventListener('click', () => {

    console.log("yay im coming here again");
    
    email.style.display = "none";
    inputEmail.style.display = "inline";
    btnModif6.style.display = "inline";
    btnModif5.style.display = "none";
    
});


const btnModif7 = document.getElementById("modif7");
const btnModif8 = document.getElementById("modif8");
const numero = document.getElementById("numero");
const inputNum = document.getElementById("displayNum");

btnModif7.addEventListener('click', () => {

    console.log("yay im coming here agaaaain");
    
    numero.style.display = "none";
    inputNum.style.display = "inline";
    btnModif8.style.display = "inline";
    btnModif7.style.display = "none";
    
});