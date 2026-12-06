  

    // Section Switching

    function showSection(id) {

      document.querySelectorAll('.content').forEach(sec => sec.classList.remove('active'));

      document.getElementById(id).classList.add('active');

    }



    // Carousel

    let currentSlide = 0;

    const slides = document.querySelectorAll('#carousel img');

    function showNextSlide() {

      slides[currentSlide].classList.remove('active');

      currentSlide = (currentSlide + 1) % slides.length;

      slides[currentSlide].classList.add('active');

    }
    setInterval(showNextSlide, 3000);

/* Hamburger Menu */
const hamburger = document.getElementById("hamburger");
const navMenu = document.getElementById("navMenu");

hamburger.addEventListener("click", () => {
    navMenu.classList.toggle("active");
});

/* Mobile Dropdown Toggle */
const dropdownLinks = document.querySelectorAll(".dropdown > a");

dropdownLinks.forEach(link => {

    link.addEventListener("click", function(e){

        if(window.innerWidth <= 992){

            e.preventDefault();

            const parent = this.parentElement;

            document.querySelectorAll(".dropdown").forEach(item => {
                if(item !== parent){
                    item.classList.remove("active");
                }
            });

            parent.classList.toggle("active");
        }

    });

});



    // Feedback Form

    function validateForm() {

      alert("Thank you! Your feedback has been submitted.");

      return false;

    }

    function refreshForm() {

      document.getElementById("feedbackForm").reset();

    }


/*
    // Library Books

    const books = [

      { title: "Science", description: "Explore Physics, Chemistry, and Biology.", image: "science.jpg", pdf: "science.pdf" },

      { title: "Mathematics", description: "Master algebra, geometry, and numbers.", image: "maths.jpg", pdf: "maths.pdf" },

      { title: "English", description: "Enhance reading and writing.", image: "english.jpg", pdf: "english.pdf" },

    ];

    const bookGrid = document.getElementById("bookGrid");

    books.forEach(book => {

      const box = document.createElement("div");

      box.classList.add("book-box");

      box.innerHTML = `

        <img src="${book.image}" alt="${book.title}">

        <div class="book-content">

          <h3>${book.title}</h3>

          <p>${book.description}</p>

          <a href="#" class="read-more" onclick="openPDF('${book.pdf}')">Read More</a>

        </div>`;

      bookGrid.appendChild(box);

    });



    function openPDF(pdfUrl) {

      document.getElementById("pdfFrame").src = pdfUrl;

      document.getElementById("pdfModal").classList.add("active");

    }

    function closePDF() {

      document.getElementById("pdfModal").classList.remove("active");

      document.getElementById("pdfFrame").src = "";

    }
      */
            // =========================
// GALLERY POPUP
// =========================

const images = document.querySelectorAll(".gallery-grid img");

const popup = document.getElementById("popup");

const popupImg = document.getElementById("popup-img");


let currentIndex = 0;



function openPopup(index){

    currentIndex = index;

    popupImg.src = images[index].src;

    popup.classList.add("active");

}




function closePopup(){

    popup.classList.remove("active");

}




function nextImage(){

    currentIndex++;

    if(currentIndex >= images.length){

        currentIndex = 0;

    }


    popupImg.src = images[currentIndex].src;

}
function prevImage(){

    currentIndex--;

    if(currentIndex < 0){

        currentIndex = images.length-1;

    }
    popupImg.src = images[currentIndex].src;

}
// Keyboard control

document.addEventListener("keydown",function(e){
    if(!popup.classList.contains("active"))
        return;


    if(e.key==="ArrowRight")
        nextImage();


    if(e.key==="ArrowLeft")
        prevImage();


    if(e.key==="Escape")
        closePopup();


});

// Click outside image closes popup
popup.addEventListener("click",function(e){

    if(e.target === popup){

        closePopup();

    }

});

//art-craft-section


// Image zoom on click

let photos = document.querySelectorAll(".art-card img");


photos.forEach(function(photo){


    photo.addEventListener("click",function(){


        this.style.transform="scale(1.15)";


        setTimeout(()=>{


            this.style.transform="scale(1)";


        },400);


    });


});


//health-hygiene



// Highlight rows on click

let rows=document.querySelectorAll("tbody tr");


rows.forEach(row=>{


row.addEventListener("click",()=>{


row.style.background="#b2ebf2";


setTimeout(()=>{

row.style.background="";

},500);



});


});


//sps-library

// Image zoom on click

let photos = document.querySelectorAll(".spslibrary-card img");


photos.forEach(function(photo){


    photo.addEventListener("click",function(){


        this.style.transform="scale(1.15)";


        setTimeout(()=>{


            this.style.transform="scale(1)";


        },400);


    });


});
//computerLab

// Image zoom on click

let photos = document.querySelectorAll(".computerLab-card img");


photos.forEach(function(photo){


    photo.addEventListener("click",function(){


        this.style.transform="scale(1.15)";


        setTimeout(()=>{


            this.style.transform="scale(1)";


        },400);


    });


});
//sports

// Image zoom on click

let photos = document.querySelectorAll(".sports-card img");


photos.forEach(function(photo){


    photo.addEventListener("click",function(){


        this.style.transform="scale(1.15)";


        setTimeout(()=>{


            this.style.transform="scale(1)";


        },400);


    });


});
//Dance

// Image zoom on click

let photos = document.querySelectorAll(".dance-card img");


photos.forEach(function(photo){


    photo.addEventListener("click",function(){


        this.style.transform="scale(1.15)";


        setTimeout(()=>{


            this.style.transform="scale(1)";


        },400);


    });


});
// CONTACT FORM SCRIPT


document
.getElementById("feedbackForm")
.addEventListener("submit", function(e){


e.preventDefault();



let name =
document.getElementById("name").value.trim();


let email =
document.getElementById("email").value.trim();


let phone =
document.getElementById("phone").value.trim();


let message =
document.getElementById("messageBox").value.trim();



let status =
document.getElementById("status");




if(
name === "" ||
email === "" ||
phone === "" ||
message === ""
){


status.style.color="red";

status.innerHTML =
"Please fill all fields";


return;


}




status.style.color="green";


status.innerHTML =
"Your message submitted successfully!";



document
.getElementById("feedbackForm")
.reset();



});





// RESET BUTTON
function refreshForm(){
document
.getElementById("feedbackForm")
.reset();
document
.getElementById("status")
.innerHTML="";
}

//Contact-container

document
.getElementById("feedbackForm")
.addEventListener("submit",function(event){
event.preventDefault();
document.getElementById("message")
.innerHTML =
"Feedback submitted successfully!";
this.reset();
});


//Feedback Form and contact us form

  
    document.getElementById("feedbackForm").addEventListener("submit", function(event) {
      event.preventDefault();
      alert("Feedback submitted successfully!");
      this.reset();
    });
  

