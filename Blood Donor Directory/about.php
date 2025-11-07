<?php 

	//include header file
	include ('include/header.php');

?>

<style>
.size {
    padding: 80px 0px;
}

img {
    width: 300px;
    height: 300px;
}

h2 {
    color: #e74c3c;
}

.white {
    background-color: white;
}

p {
    font-size: 18px;
}

.right {
    float: right;
}

h1 {
    color: white;
}

.size {
    min-height: 0px;
    padding: 60px 0 40px 0;

}

.flex {
    display: flex;
    justify-content: center;
    align-items: center;
}
</style>
<div class="container-fluid red-background size">
    <div class="row">
        <div class="col-md-6 offset-md-3 ">
            <h1 class="text-center">About Us</h1>
            <hr class="white-bar">
        </div>
    </div>
</div>
<div class="container-fluid size">

    <div class="container">
        <div class="row">
            <div class="col-md-6 flex"><img src="img/binoculars.png" alt="Our Vission"
                    class="rounded float-left img-fluid"></div>
            <div class="col-md-6">
                <h2 class="text-center">Our Vission</h2>
                <hr class="red-bar">
                <p>
                    Our vision is to create a world where blood donation is easily accessible to those in need, and
                    where every person has the opportunity to become a blood donor and make a positive impact in their
                    community. We believe in leveraging technology to make the donation process more efficient, secure,
                    and user-friendly, ultimately contributing to the overall health and wellbeing of our society.
                </p>

            </div>
        </div>
    </div>
</div>

<div class="container-fluid white size">
    <div class="container ">
        <div class="container">
            <div class="row" style="display: flex; flex-direction: row
		; align-items: start;">
                <div class="col-md-6 flex " style=""><img src="img/target.png" alt="Our Vission"
                        class="rounded img-fluid float-right"></div>
                <div class="col-md-6">
                    <h2 class="text-center">Our Goal</h2>
                    <hr class="red-bar">
                    <p>
                        The vision of this project is to create a user-friendly platform that allows for efficient blood
                        donation and request management. Through this platform, we aim to facilitate the process of
                        blood donation and provide timely assistance to those in need.
                    </p>
                    <p>
                        Our goal is to leverage technology to bridge the gap between blood donors and seekers, thereby
                        making a positive impact on the lives of people in our community. We envision this project as a
                        sustainable solution that can continue to evolve and grow with the changing needs of the
                        community.
                    </p>
                </div>

            </div>
        </div>
    </div>
</div>


<div class="container-fluid size">
    <div class="container">
        <div class="row">
            <div class="col-md-6 flex"><img src="img/goal.png" alt="Our Vission" class="rounded float-left img-fluid">
            </div>
            <div class="col-md-6">
                <h2 class="text-center">Our Mission</h2>
                <hr class="red-bar">
                <p>
                    Our blood donation website provides a seamless user experience for those looking to donate blood or
                    request blood donations. Our goal is to make the donation process as efficient as possible, reducing
                    the time and effort required to connect donors with seekers. With our emphasis on security and
                    privacy, donors can feel confident that their personal and medical information is kept safe.
                </p>
                <p>
                    Our platform is accessible to anyone, regardless of their technical background or level of
                    experience, and we strive to make the user interface as simple and intuitive as possible. By helping
                    to increase the availability of blood donations, we hope to make a meaningful difference in the
                    lives of those in need.
                </p>
            </div>
        </div>
    </div>
</div>
<?php 

	//include footer file
	include ('include/footer.php');

?>