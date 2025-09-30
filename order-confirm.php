<?php
include './includes/header.php';
?>

<style>
.form-group>i {
    display: inline-block;
    position: absolute;
    right: 25px;
    top: 49px;
    font-size: 16px;
    color: var(--body-color);
}

.order-sec {
    margin: 170px 0 50px 0;
}

.quote-form {
    /*    background-color: transparent;
    box-shadow: none;
*/
}

.img_cards {
    display: flex;
    align-items: center;
    justify-content: left;
    gap: 7px;
}

.img_cards img {
    width: 12%;
}

.contact-sec {
    display: none;
}
</style>

<section class="order-sec">
    <div class="container">
        <div class="title-area mb-30 text-center">
            <span class="sub-title2"><i class="fa fa-shopping-cart"></i> Order Review</span>
            <h1 class="sec-title">We would like to hear from you</h1>
        </div>
        <p class="mt-n2 mb-4 text-center">Heads up! We require that you sign up for a Design Verse Studios services and
            packages.
            <br> We make all your dreams come true in a successful project.
        </p>
        <div class="inner-container">

            <div class="row g-4">
                <div class="col-sm-6">
                    <div class="info-item">
                        <h4>Package Information</h4>
                        <ul>
                            <li>
                                <strong>Package Name</strong>
                                <span id='pkg-name'></span>
                            </li>
                            <li>
                                <strong>Package Price</strong>
                                <span id='pkg-price'></span>
                            </li>
                        </ul>
                    </div>
                    <div class="info-item">
                        <h4>Personal Information</h4>
                        <ul>
                            <li>
                                <strong>Name</strong>
                                <span id='c-name'></span>
                            </li>
                            <li>
                                <strong>Email</strong>
                                <span id='c-email'></span>
                            </li>
                            <li>
                                <strong>Phone</strong>
                                <span id='c-phone'></span>
                            </li>
                            <li>
                                <strong>Message</strong>
                                <span id='c-message'></span>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="info-item">
                        <h4>Billing Information</h4>
                        <ul>
                            <li>
                                <strong>Name</strong>
                                <span id='bill-name'></span>
                            </li>
                            <li>
                                <strong>Email</strong>
                                <span id='bill-email'></span>
                            </li>
                            <li>
                                <strong>Phone</strong>
                                <span id='bill-phone'></span>
                            </li>
                            <li>
                                <strong>Street</strong>
                                <span id='bill-street'></span>
                            </li>
                            <li>
                                <strong>City</strong>
                                <span id='bill-city'></span>
                            </li>
                            <li>
                                <strong>Zip</strong>
                                <span id='bill-zip'></span>
                            </li>

                        </ul>
                    </div>
                </div>
                <div class="col-12">
                    <!-- <form action="https://webversestudios.com/design-verse-email/send" method="post"> -->
                        <div id='final-form-fields'></div>
                        <button class="as-btn gr-btn proceed-btn" type="submit">Proceed</button>
                    <!-- </form> -->
                </div>
            </div>
        </div>
    </div>
</section>


<?php
include './includes/footer.php';
?>
<script>
$(document).ready(function() {
    const formData1 = JSON.parse(sessionStorage.getItem('formData-1'))
    const formData2 = JSON.parse(sessionStorage.getItem('formData-2'))
    $("#c-name").html(formData1.name)
    $("#c-email").html(formData1.email)
    $("#c-phone").html(formData1.phone)
    $("#c-message").html(formData1.message)
    $("#pkg-name").html(formData1['package-name'])
    $("#pkg-price").html(`$${Number(formData1['package-price']).toFixed(2)}`)
    $("#bill-name").html(formData2['bill-name'])
    $("#bill-email").html(formData2['bill-email'])
    $("#bill-phone").html(formData2['bill-phone'])
    $("#bill-street").html(formData2['bill-street'])
    $("#bill-city").html(formData2['bill-City'])
    $("#bill-zip").html(formData2['bill-zip'])
    Object.keys(formData1).forEach(key => {
        $("#final-form-fields").append(
            `<input type='hidden' name='${key}' value='${formData1[key]}' />`)
    });
    Object.keys(formData2).forEach(key => {
        $("#final-form-fields").append(
            `<input type='hidden' name='${key}' value='${formData2[key]}' />`)
    });
    // $(".proceed-btn").click(async () => {
    //     const formObj = {
    //         ...formData1,
    //         ...formData2
    //     }
    //     const res = await fetch('process.php', {
    //         method: "POST",
    //         headers: {
    //             "Content-Type": "application/json"
    //         },
    //         body: JSON.stringify(formDataObj)
    //     })
    //     const resJson = await res.json()
    // })
})
</script>