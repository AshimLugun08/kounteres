<style>
    .accordion {
        background-color: #eee;
        color: #444;
        cursor: pointer;
        padding: 5px 30px;
        margin: 5px 0px;
        width: 100%;
        text-align: left;
        border: none;
        outline: none;
        transition: background-color 0.3s ease-in-out;
        font-size: 16px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .accordion.active,
    .accordion:hover {
        background-color: #ccc;
    }

    .panel {
        padding: 0 18px;
        background-color: white;
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s ease-out;
    }

    /* Arrow Icon */
    .accordion .arrow {
        font-size: 16px;
        transition: transform 0.3s ease-in-out;
    }

    /* Rotate arrow when active */
    .accordion.active .arrow {
        transform: rotate(180deg);
    }

    #category_list {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 15px;
        text-align: center;
    }

    .mobile-view {
        display: contents;
        justify-content: space-between;
    }

    .mobile-view {
        display: contents;
        justify-content: space-between;
    }

    .switch-selection {
        width: 50%;
    }

    .switch-label {
        float: unset;
    }

    

    .category-toggle input {
        display: none;
    }

    .category-toggle label {
        flex: 1;
        text-align: center;
        padding: 4px 0;
        font-size: 18px;
        font-weight: bold;
        cursor: pointer;
        transition: all 0.3s ease;
        color: white;
        background-color: #6c757d;
        /* Default Gray */
    }

    .category-toggle label:first-of-type {
        border-right: 2px solid white;
    }

    /* Default checked Non Veg */
    .category-toggle input[id="nonveg"]:checked+label {
        background-color: #e73c54;
        /* Red */
    }

    .category-toggle input[id="veg"]:checked+label {
        background-color: #28a745;
        /* Green */
    }

    #carouselExampleControls {
        margin-top: auto !important;
        margin-top: 5px;
    }

    .carousel-inner {
        padding: 7px;
    }

    .carousel-inner img {
        border-radius: 10px;
    }
</style>

<style>
    .mobile-view {
        display: none;
    }

    @media(max-width:430px) {
        .desktop-view {
            display: none;
        }

        .mobile-view {
            display: contents;
            justify-content: space-between;
        }

        .switch-selection {
            width: 50%;
        }

        .switch-label {
            float: unset;
        }

        .category-toggle {
            display: flex;
            gap: 20px;
            width: 100%;
            margin-bottom: 10px;
            padding: 0px 20px;
            justify-content: center;
            align-items: center;
            /* border-radius: 30px; */
            border-bottom-left-radius: 5px;
            border-bottom-right-radius: 5px;
            overflow: hidden;
            /* box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); */
            background: none;
        }

        .category-toggle input {
            display: none;
        }

        .category-toggle label {
            flex: 1;
            text-align: center;
            padding: 4px 0;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            color: white;
            background-color: #6c757d;
            /* Default Gray */
            border-radius: 7px;
        }

        .category-toggle label:first-of-type {
            border-right: 2px solid white;
        }

        /* Default checked Non Veg */
        .category-toggle input[id="nonveg"]:checked+label {
            background-color: #e73c54;
            /* Red */
        }

        .category-toggle input[id="veg"]:checked+label {
            background-color: #28a745;
            /* Green */
        }

        #carouselExampleControls {
            margin-top: auto !important;
            margin-top: 5px;
        }

        .carousel-inner {
            padding: 7px;
        }

        .carousel-inner img {
            border-radius: 10px !important;
            padding: 0px !important;
        }

        #top-slider {
            padding: 0px !important;
        }
    }
</style>


<div class="container mobile-view">
    <div class="section-title text-center" style="margin-bottom:0px">

        <!-- <h3 class="sub-title">Dashboard Category</h3> -->

        <!-- <div>
                <h2 class="title" style="font-family:auto">Top Categories</h2>
            </div> -->
        <div>
            <!-- <label>Non Veg</label>&nbsp;&nbsp;<input type="checkbox">&nbsp;&nbsp;<label>Veg</label> -->
            <!-- <div class="switch" style="margin:auto; width: -webkit-fill-available;">
                    <input type="radio" class="switch-input category_toggle" name="view" value="11" id="week" checked>
                    <label for="week" class="switch-label switch-label-off" style="text-align: center;">Non Veg</label>
                    <input type="radio" class="switch-input category_toggle" name="view" value="10" id="month">
                    <label for="month" class="switch-label switch-label-on" style="text-align: center;">Veg</label>
                    <span class="switch-selection"></span>
                </div> -->

            <div class="category-toggle">
                <!-- <input type="radio" class="switch-input category_toggle2" name="view" value="11" id="nonveg" checked>
                <label for="nonveg" style="background-color: #e73c54;">Non Veg</label>
                <input type="radio" class="switch-input category_toggle2" name="view" value="10" id="veg">
                <label for="veg">Veg</label> -->
                <div style="width: 50%;">
                    <input type="radio" class="switch-input category_toggle2" name="view" value="11" id="nonveg" checked>
                    <label for="nonveg" style="background-color: white;  padding: 6px 10px;  text-align: justify; width:100%; border:2px solid #e73c54; color:black"><span style="display: inline-flex; height: 22px; position: relative; top: -4px;padding: 2px 4px; text-align: center; border: 2px solid #e73c54; margin: 0px 2px;"><i class="fas fa-circle" style="font-size: x-small; color:#e73c54;position: relative;top: 2.4px;"></i></span> <span style="font-weight: lighter;">Non Veg</span></label> <!-- Set initial red color -->
                </div>
                <div style="width: 50%;">

                    <input type="radio" class="switch-input category_toggle2" name="view" value="10" id="veg">
                    <label for="veg" style="background-color: white; width:100%; padding: 6px 10px;  text-align: justify; border:2px solid rgb(224, 224, 224); color:black"><span style="display: inline-flex; height: 22px; position: relative; top: -4px;padding: 2px 4px; text-align: center; border: 2px solid rgb(0, 85, 7); margin: 0px 2px;"><i class="fas fa-circle" style="font-size: x-small; color:rgb(0, 85, 7);position: relative;top: 2.4px;"></i></span> <span style="font-weight: lighter;">Veg</span></label>

                    <!-- <label for="veg" style="width: 100%;">Veg</label> -->
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const nonVegLabel = document.querySelector('label[for="nonveg"]');
        const vegLabel = document.querySelector('label[for="veg"]');
        const nonVegInput = document.getElementById("nonveg");
        const vegInput = document.getElementById("veg");

        function updateColors() {
            if (nonVegInput.checked) {
                nonVegLabel.style.borderColor = "#e73c54"; // Red
                vegLabel.style.borderColor = "rgb(224, 224, 224)"; // Default gray
            } else {
                vegLabel.style.borderColor = "rgb(0, 85, 7)"; // Green
                nonVegLabel.style.borderColor = "rgb(224, 224, 224)"; // Default gray
            }
        }

        nonVegInput.addEventListener("change", updateColors);
        vegInput.addEventListener("change", updateColors);
    });
</script>


<!-- Accordions -->
<div style="height: 82vh; overflow:auto" id="main_category_list">
    <?php if (!empty($prodcat)) {
        foreach ($prodcat as $cat) {
            $category = $this->db->get_where("lowcategory", array('subcat_id' => $cat['id']))->result_array();
    ?>


            <button class="accordion" <?php if (empty($category)) { ?> onclick="window.location.href='<?php echo base_url('/website/shop/?dash_cat=' . $cat['id']); ?>'" <?php } ?>>
                <div>
                    <img src="<?php echo base_url($cat['image_path']); ?>" style="width: 70px; height: 70px; border-radius: 50%;"> &nbsp;&nbsp; <span style="font-weight:bolder"><?php echo $cat['name']; ?></span>
                </div>

                <div>
                    <?php if (!empty($category)) { ?>
                        <span class="arrow">&#9660;</span>
                    <?php } ?>
                </div>

            </button>
            <div class="panel">
                <?php

                ?>
                <div class="row-contant" id="category_list">

                    <?php if (!empty($category) && $category != "") {
                        foreach ($category as $subcat) { ?>
                            <div class="category-card" style="display: flex; flex-direction: column; align-items: center; text-align: center;">
                                <a href="<?= base_url('website/shop/?dash_cat=' . $cat['id']) . '&sub_cat=' . $subcat['id']; ?>">
                                    <img class="category-img" src="<?= base_url($subcat['image_path']); ?>" alt="dashboard category" style="width:60px; height:60px !important; object-fit: cover; border-radius: 50%; border: 2px solid white;">
                                </a>
                                <div class="center-tex cat_text" style="font-size: 13px;white-space: normal; word-wrap: break-word; max-width: 100px; margin-top: 5px;">
                                    <?= $subcat['name'] ?>
                                </div>
                            </div>
                    <?php }
                    } ?>
                </div>
            </div>
    <?php }
    } ?>
</div>

<script>
    // document.addEventListener("DOMContentLoaded", function() {
    //     var accordions = document.querySelectorAll(".accordion");

    //     accordions.forEach(function(accordion) {
    //         accordion.addEventListener("click", function() {
    //             // Close all other accordions
    //             accordions.forEach(function(acc) {
    //                 if (acc !== accordion) {
    //                     acc.classList.remove("active");
    //                     acc.nextElementSibling.style.maxHeight = null;
    //                 }
    //             });

    //             // Toggle the clicked accordion
    //             this.classList.toggle("active");
    //             var panel = this.nextElementSibling;
    //             if (panel.style.maxHeight) {
    //                 panel.style.maxHeight = null;
    //             } else {
    //                 panel.style.maxHeight = panel.scrollHeight + "px";
    //             }
    //         });
    //     });
    // });
</script>



<script>
    $('.category_toggle2').click(function() {
    let type = $(this).val();
    $('#top_loader').css({
        'width': '0%',
        'opacity': '1'
    }).animate({
        width: '100%'
    }, 300);

    $.ajax({
        method: "post",
        url: "<?php echo base_url("admin/masterkey/changefoodcat2"); ?>",
        data: {
            type: type
        },
        xhr: function() {
            let xhr = new window.XMLHttpRequest();
            xhr.upload.addEventListener("progress", function(evt) {
                if (evt.lengthComputable) {
                    let percentComplete = (evt.loaded / evt.total) * 100;
                    $('#top_loader').css('width', percentComplete + '%');
                }
            }, false);
            return xhr;
        },
        success: function(response) {
            if (type == 11) {
                $('#offer-area').css('background', '#99335438');
            } else {
                $('#offer-area').css('background', '#00800036');
            }

            response = JSON.parse(response);
            $('#main_category_list').html(response.cat_table);

            if (response.banner_div != undefined) {
                $('.carousel-inner').html(response.banner_div);
            }

            $('#top_loader').animate({
                width: '100%'
            }, 300, function() {
                $(this).css({
                    'opacity': '0'
                });
            });

            // *** THIS IS THE KEY CHANGE ***
            // Re-apply the accordion JavaScript *after* the HTML is loaded:
            initializeAccordion(); // Call the function to set up the accordion
        }
    });
});


// Function to initialize the accordion functionality:
function initializeAccordion() {
    var accordions = document.querySelectorAll(".accordion");

accordions.forEach(function(accordion) {
    accordion.addEventListener("click", function() {
        // Close all other accordions
        accordions.forEach(function(acc) {
            if (acc !== accordion) {
                acc.classList.remove("active");
                var panel = acc.nextElementSibling;  // Get the panel of the other accordion
                if (panel && panel.style) { // Check if panel exists and has style
                    panel.style.maxHeight = null;
                }
            }
        });

        // Toggle the clicked accordion
        this.classList.toggle("active");
        var panel = this.nextElementSibling; // Get the panel of the clicked accordion

        // ***KEY IMPROVEMENT: Check if panel exists before accessing its style***
        if (panel && panel.style) {  // Check if panel exists and has style
            if (panel.style.maxHeight) {
                panel.style.maxHeight = null;
            } else {
                panel.style.maxHeight = panel.scrollHeight + "px";
            }
        } else {
            console.error("Panel element not found for accordion:", this); // Log an error for debugging
        }
    });
});
}

// Call initializeAccordion() once when the page loads initially
$(document).ready(function() {
    initializeAccordion();
});

</script>
</script>