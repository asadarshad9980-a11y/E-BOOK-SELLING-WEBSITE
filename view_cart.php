body{
    padding: 0;
    margin: 0;
  }


  /* NAVBAR CSS STARTS */
  /* Initial transparent navbar */
#navbar {
  background-color: transparent;
  transition: background-color 0.3s ease, box-shadow 0.3s ease;
}

/* When scrolled */
#navbar.scrolled {
  background-color: #030f27;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
}

/* Navigation link styles */
#a2 a {
  text-decoration: none;
  color: #ffffff;
  padding-left: 15px;
  display: block;
}

#a2 a:hover {
  color: rgb(176, 62, 62);
}

.navbar-nav a {
  font-size: 15px;
  text-transform: uppercase;
  font-weight: 500;
}





.card:hover{
    transform: scale(1.05);
    transition: transform 0.3s;
    box-shadow: 0px 10px 16px rgba(0,0,0,0.4);
  }
/* NAVBAR CSS ENDS */



.title {
    text-align: center;
    font-size: 2.5em;
    margin-bottom: 40px;
    color: #fdfeff;
}




/* CAROUSEL CSS STARTS */


.carousel-item img{
    height: 700px;
}
.carousel-item{
    height: 100vh;
    min-height: 300px;
}

.carousel-caption{
    z-index: 2;
    margin-bottom: 150px;
}
.carousel-caption h5{
    font-size: 45px;
    text-transform: uppercase;
    letter-spacing: 2px;
    margin-top: 25px;


}
.carousel-caption p{
    width: 60%;
    margin: auto;
    font-size: 15px;
    line-height: 2;
}
.carousel-inner::before{
    content:'';
    position: absolute;
    width: 100%;
    height: 100%;
    top: 0;
    left: 0;
    background: rgba(0,0,0,0.4);
    z-index: 1;
}


/* CAROUSEL CSS ENDS */


.w-100{
    height: 100vh;
}
.services .card-body i{
    font-size: 30px;
}
h3{
    font-family:'Aptos Narrow';
}
h2{
    font-family: 'Times New Roman' ;
}


/* BLOG CSS STARTS*/



.animated-card:hover {
    transform: scale(1.05);
    transition: transform 0.3s;
}

.custom-button {
display: inline-block;
padding: 10px 5px;
color: white; 
font-size: 16px;
text-decoration: none; 
transition: background-color 0.3s ease, transform 0.2s ease; 
}
.custom-button:hover { 
transform: scale(1.05); 
}

.card:hover{
    box-shadow: 0px 13px 16px rgba(0,0,0,0.4);
}

/* BLOG CSS ENDS */
/* TEAM CSS STARTS */

.team {
    position: relative;
    width: 100%;
    padding: 45px 0 15px 0;
}

.team .team-item {
    position: relative;
    margin-bottom: 30px;
    overflow: hidden;
}

.team .team-img {
    position: relative;
}

.team .team-img img {
    width: 100%;
}

.team .team-text {
    position: relative;
    padding: 25px 15px;
    text-align: center;
    background: #030f27;
    transition: .5s;
}

.team .team-text h2 {
    font-size: 20px;
    font-weight: 600;
    color: #fdbe33;
    transition: .5s;
}

.team .team-text p {
    margin: 0;
    color: #ffffff;
}

.team .team-item:hover .team-text {
    background: #fdbe33;
}

.team .team-item:hover .team-text h2 {
    color: #030f27;
    letter-spacing: 1px;
}

.team .team-social {
    position: absolute;
    width: 100px;
    top: 0;
    left: -50px;
    display: flex;
    flex-direction: column;
    font-size: 0;
}

.team .team-social a {
    position: relative;
    left: 0;
    width: 50px;
    height: 50px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    color: #ffffff;
}

.team .team-item:hover .team-social a:first-child {
    background: #00acee;
    left: 50px;
    transition: .3s ;
    text-decoration: none;
}

.team .team-item:hover .team-social a:nth-child(2) {
    background: #3b5998;
    left: 50px;
    transition: .45s ;
    text-decoration: none;
}

.team .team-item:hover .team-social a:nth-child(3) {
    background: #0e76a8;
    left: 50px;
    transition: .55s ;
    text-decoration: none;
}

.team .team-item:hover .team-social a:nth-child(4) {
    background: #3f729b;
    left: 50px;
    transition: .65s;
    text-decoration: none;
}
.team-item:hover{
    box-shadow:0px 13px 16px rgba(0,0,0,0.4);
    transform: scale(1.05);
    transition: transform 0.3s; 
}
/* TEAM CSS ENDS */

/* CONTACT CSS STARTS */
.contact-header {   
    padding: 20px 0;
    text-align: center;
}
.contact-header h1 {
    margin: 0;
}
.contact-form {
    background-color: white;
    border-radius: 8px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    padding: 20px;
}
.map-container {
    border: 0;
    height: 300px;
    width: 100%;
}
/* CONTACT CSS ENDS */



/* PROJECT CSS STARTS */

.pr {
    width: 80%;
    margin: 0 auto;
    padding: 20px;
}



.projects-section {
    margin-bottom: 40px;
}

.projects-section h2 {
    font-size: 2em;
    margin-bottom: 20px;
    color: #000307;
}

.projects-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 20px;
}

.project-container {
    background-color: #fff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.project-container h4 {
    font-size: 1.5 em;
    margin-bottom: 10px;
    color: #1d0458;
}

.project-container p {
    font-size: 1.1em;
    color: #838181;
}

.project-container:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
}

.past {
    border-left: 5px solid #fdbe33; 
}

.ongoing {
    border-left: 5px solid #fdbe33; 
}

/* PROJECT CSS ENDS */

/* FOOTER CSS STARTS */


.footer {
    position: relative;
    margin-top: 45px;
    padding-top: 90px;
    background: #030f27;
    color: #ffffff;
}

.footer .footer-contact,
.footer .footer-link,
.footer .newsletter {
    position: relative;
    margin-bottom: 45px;
}

.footer h2 {
    position: relative;
    margin-bottom: 20px;
    padding-bottom: 10px;
    font-size: 30px;
    font-weight: 600;
    color: #fdbe33;
    width: max-content;
    font-family:'Dancing Script';
}

.footer h2::after {
    position: absolute;
    content: "";
    background: #fdbe33;
    left: 0;
    bottom: 0;
    width: 100%;
    height: 2px;
    
}

.footer .footer-link a {
    display: block;
    margin-bottom: 10px;
    color: #ffffff;
    transition: .3s;
    text-decoration: none;
}

.footer .footer-link a::before {
    position: relative;
    content: "\f105";
    font-family: "Font Awesome 5 Free";
    font-weight: 900;
    margin-right: 10px;
}

.footer .footer-link a:hover {
    color: #fdbe33;
    letter-spacing: 1px;
}

.footer .footer-contact p i {
    width: 25px;
}

.footer .footer-social {
    position: relative;
    margin-top: 20px;
}

.footer .footer-social a {
    display: inline-block;
    width: 40px;
    height: 40px;
    padding: 7px 0;
    text-align: center;
    border: 1px solid rgba(256, 256, 256, .3);
    border-radius: 60px;
    transition: .6s ease;
}

.footer .footer-social a i {

    color: #ffffff;
}

.footer .footer-social a:hover {
    background: #fdbe33;
    border-color: #fdbe33;
}

.footer .footer-social a:hover i {
    color: #030f27;
}

.footer .newsletter .form {
    position: relative;
    max-width: 400px;
    margin: 0 auto;
}

.footer .newsletter input {
    height: 50px;
    border: 2px solid #121518;
    border-radius: 7px;
}

.footer .newsletter .btn {
    position: absolute;
    top: 5px;
    right: 5px;
    height: 40px;
    padding: 8px 10px;
    font-size: 14px;
    font-weight: 500;
    text-transform: uppercase;
    color: #fdbe33;
    background: #121518;
    border-radius: 10px;
    border: 2px solid black;
    transition: .3s;
}

.footer .newsletter .btn:hover {
    color: #121518;
    background: #fdbe33;
}

.footer .footer-menu .f-menu {
    position: relative;
    padding: 15px 0;
    font-size: 0;
    text-align: center;
    
}

.footer .footer-menu .f-menu a {
    color: #ffffff;
    font-size: 16px;
    margin-right: 15px;
    padding-right: 15px;
    border-right: 1px solid grey
}

.footer .footer-menu .f-menu a:hover {
    color: #fdbe33;
}

.footer .footer-menu .f-menu a:last-child {
    margin-right: 0;
    padding-right: 0;
    border-right: none;
}


.footer .copyright {
    padding: 30px 15px;
}

.footer .copyright p {
    margin: auto;
    text-align: left;
}



.footer .copyright p a {
    color: #fdbe33;
    font-weight: 500;
    letter-spacing: 1px;
    text-decoration: none;
}

.footer .copyright p a:hover {
    color: #ffffff;
}


/* FOOTER CSS END */
