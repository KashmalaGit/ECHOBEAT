<style>
/* Reset */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

/* Body */
body{
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg,#2b1055,#4b2b7f,#6a4bc4);
    margin:0; /* Remove body padding */
}

/* Full-width navbar */
.admin-navbar{
    width: 100%; /* Full width */
    background: linear-gradient(90deg,#2b1055,#4b2b7f,#6a4bc4);
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 14px 30px;
    box-shadow: 0 10px 30px rgba(128,0,255,0.4);
}

/* Logo */
.admin-logo{
    font-size: 22px;
    font-weight: 700;
    color: #fff;
    letter-spacing: 1px;
}

/* Menu */
.admin-menu{
    display: flex;
    gap: 20px;
}

.admin-menu a{
    color: #e6ddff;
    text-decoration: none;
    font-size: 15px;
    font-weight: 500;
    padding: 8px 14px;
    border-radius: 20px;
    transition: 0.3s;
}

.admin-menu a:hover{
    background: rgba(255,255,255,0.15);
}

/* Logout button */
.logout-btn{
    background: #ef4444;
    color: #fff !important;
}

/* Mobile */
@media(max-width:768px){
    .admin-menu{
        flex-wrap: wrap;
        gap: 10px;
    }
}
</style>

<div class="admin-navbar">
    <div class="admin-logo">EchoBeat Admin</div>

    <div class="admin-menu">
        <a href="../dashboard/dashboard.php">Dashboard</a>
        <a href="../vedio/vedioalbum.php"> vedio Album</a>
       <a href="../audio/audio.php"> Audio Album</a>
        <a href="../events/manage.php">Events</a>
        <a href="../testimonial/manage.php">Testimonials</a>
        <a href="../artist/artist.php">Artist</a>
            <a href="../contact/adminpanel.php">Contact</a>
        
                <a href="../booking/booking_list.php">Booking</a>
        

        <a href="../logout.php" class="logout-btn">Logout</a>
    </div>
</div>
