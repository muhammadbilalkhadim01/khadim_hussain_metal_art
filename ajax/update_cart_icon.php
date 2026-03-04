<?php
session_start();
$user_id=session_id();
require_once('../admin/database.php');

$query = "SELECT * FROM cart_temp WHERE user_id='$user_id'";
$carts = db::getRecords($query);

if($carts){
    $cart_count=count($carts);
    $total_amount=0;
    foreach($carts as  $cart) {
 
        $total_amount=$total_amount+$cart['total_price'];
    }
}

if($carts){ 
?>
    <header class="header-area header-style-1 header-height-2">
        <div class="mobile-promotion">
            <span>Grand opening, <strong>up to 15%</strong> off all items. Only <strong>3 days</strong> left</span>
        </div>
        <div class="header-top header-top-ptb-1" style="background-color:#EFC205;">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-xl-3 col-lg-4 d-none d-lg-block">
                        <div class="header-info">
                            
                            
                            
                            <ul>
                                <li class="text-white">E-Mail : <a class="text-white" href="mailto:subathevan@sksupermarkt.de"> subathevan@sksupermarkt.de</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-4 d-none d-lg-block">
                        <div class="text-center">
                            <div id="news-flash" class="d-inline-block">
                                <ul>
                                    <li style="color:white;">100% Sichere Lieferung ohne Kontakt zum Kurier</li>

                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    <style>
                        
                          @media screen and (min-width: 320px) and (max-width: 500px) {
                                .sml_screen_justify {
                                        justify-content: center!important;
                                }
                            }
                        
                        
                    </style>
                    
                    
                    <div class="col-xl-3 col-lg-4 col-sm-12">
                        <div class="header-info header-info-right sml_screen_justify">
                            <div id="google_translate_element"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="header-middle header-middle-ptb-1 d-none d-lg-block">
            <div class="container">
                <div class="header-wrap px-5">
                    <div class="logo">
                        <a href='index.php'><img src="assets/logo-1.png" alt="logo" /></a>
                    </div>
                    <div class="header-right">
                        <div class="search-style-2 d-flex justify-content-center">
                            <form action="#">
                                <select class="select-active">
                                    <option>Alle Kategorien</option>
                                    <?php

                                $query = "SELECT * FROM categories";
                                $categories = db::getRecords($query);
                                if ($categories != NULL) {
                                    foreach ($categories as $category) {
                                        ?>
                                    <option value="<?php $category['id'] ?>"><?php echo $category['title'] ?></option>
                                    <?php }
                                } else { ?>
                                    <li>Keine Kategorien verfügbar</li>

                                    <?php } ?>
                                </select>
                                <input type="text" placeholder="Nach Elementen suchen..." />
                            </form>
                        </div>
                        <div class="header-action-right">
                            <div class="header-action-2" id="">
                                <div class="header-action-icon-2">
                                    <a class='mini-cart-icon' href='cart.php'>
                                        <img alt="Nest" src="assets/imgs/theme/icons/icon-cart.svg" />
                                        <?php
                                            $query = "SELECT * FROM cart_temp WHERE user_id='$user_id'";
                                            $carts = db::getRecords($query);

                                            if ($carts) {
                                                $cart_count = count($carts);
                                                $total_amount = 0;
                                                foreach ($carts as $cart) {
                                                    $total_amount = $total_amount + $cart['total_price'];
                                                }
                                            }

                                            if ($carts) {
                                                ?>
                                        <span class="pro-count blue"><?php echo $cart_count; ?></span>
                                        <?php } else { ?>
                                        <span class="pro-count blue">0</span>
                                        <?php } ?>
                                    </a>
                                    <a href='cart.php'><span class="lable">Wagen</span></a>

                                    <div class="cart-dropdown-wrap cart-dropdown-hm2">
                                        <?php
                                    if ($carts) {
                                        ?>
                                        <ul>
                                            <?php
                                            foreach ($carts as $cart) {
                                                $cart_id = $cart['id'];
                                                $product_id = $cart['product_id'];
                                                $product_quantity = $cart['quantity'];
                                                $product_size = $cart['size'];
                                                
                                                $query = "SELECT * FROM product_images WHERE product_id='$product_id'";
                                                $image = db::getRecord($query);

                                                $query = "SELECT * FROM products WHERE id='$product_id'";
                                                $product = db::getRecord($query);
                                                
                                                 $short_title    =  $product['product_title'];


                                                $query = "SELECT * FROM product_sizes WHERE size='$product_size' AND product_id='$product_id'";
                                                $size = db::getRecord($query);
                                                
                                                if ($product['sale'] == '1') {
                                                    $product_price   = $size['price'];
                                                    $product_price = $size['price'] - ($size['price'] * $product['product_discount']/100);
                                                } else {
                                                    $product_price = $size['price'];
                                                }

                                                ?>
                                            <li>
                                                <div class="shopping-cart-img" style="margin-right:0px;flex: 0 0 48px;">
                                                    <a href='single_product.php?p_id=<?php echo $product['id'] ?>'><img alt="Nest" src="./admin/uploads/products/<?php echo $image['product_image_name']; ?>" /></a>
                                                </div>
                                                <div class="shopping-cart-title">
                                                    <h4><a href='single_product.php?p_id=<?php echo $product['id'] ?>'><?php echo substr($short_title, 0, 10); ?>...</a></h4>
                                                    <h4><span><?php echo $product_quantity; ?> × </span>€ <?php echo $product_price; ?></h4>
                                                </div>
                                                <div class="shopping-cart-delete">
                                                    <a onclick="remove_from_cart('<?php echo $cart_id; ?>')"><i class="fi-rs-cross-small"></i></a>
                                                </div>
                                            </li>
                                            <?php } ?>
                                        </ul>

                                        <div class="shopping-cart-footer">
                                            
                                            <div class="shopping-cart-button justify-content-center">
                                                <a class='outline mb-3' href='cart.php'>Warenkorb anzeigen</a>
                                                <a href='checkout.php'>Zur Kasse gehen</a>
                                            </div>
                                        </div>
                                        <?php } else { ?>
                                        <div class="d-flex justify-content-center">
                                            <h5>Warenkorb ist leer.</h5>
                                        </div>
                                        <?php
                                    } ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="header-bottom header-bottom-bg-color sticky-bar">
            <div class="container">
                <div class="header-wrap header-space-between position-relative">
                    <!--<div class="logo logo-width-1 d-block d-lg-none">-->
                    <!--    <a href='index.php'><img src="assets/logo-1.png" alt="logo" /></a>-->
                    <!--</div>-->




                    <div class="header-nav d-none d-lg-flex">
                        <div class="main-categori-wrap d-none d-lg-block">
                            <a class="categories-button-active" href="#">
                                <span class="fi-rs-apps"></span> <span class="et">Durchsuchen</span> Alle Kategorien
                                <i class="fi-rs-angle-down"></i>
                            </a>
                            <div class="categories-dropdown-wrap categories-dropdown-active-large font-heading">
                                <div class="d-flex categori-dropdown-inner">
                                    <?php
                                    $query = "SELECT * FROM categories";
                                    $categories = db::getRecords($query);

                                    if ($categories != NULL) {
                                        $count = 0;
                                        $totalCategories = count($categories);

                                        foreach ($categories as $category) {
                                            if ($count % 5 == 0) {
                                                // Start a new column after every 5 categories
                                                if ($count > 0) {
                                                    echo '</ul>';
                                                }
                                                echo '<ul' . ($count + 5 >= $totalCategories ? ' class="end"' : '') . '>';
                                            }
                                            ?>
                                    <li>
                                        <a href='shop.php?cat_id=<?php echo $category['id']; ?>'><img class="rounded" src="admin/uploads/categories/<?php echo $category['image_name'] ?>" alt=""> <?php echo $category['title'] ?></a>
                                    </li>
                                    <?php
                                            $count++;
                                        }

                                        // Close the last ul tag
                                        echo '</ul>';
                                    } else {
                                        echo '<ul><li>Keine Kategorien verfügbar</li></ul>';
                                    }
                                    ?>
                                </div>
                                
                                
                            </div>
                        </div>
                        <div class="main-menu main-menu-padding-1 main-menu-lh-2 d-none d-lg-block font-heading">
                            <nav>
                                <ul>
                                    <li>
                                        <a href='index.php'>Heimat</a>
                                    </li>
                                    <li>
                                        <a href='about.php'>Über</a>
                                    </li>
                                    <li>
                                        <a href='shop.php'>Laden</a>
                                    </li>
                                    <li class="position-static">
                                        <a href="catagories.php">Populäre Kategorien<i class="fi-rs-angle-down"></i></a>
                                        <ul class="mega-menu">

                                            <?php
                                            $query = "SELECT * FROM categories";
                                            $categories = db::getRecords($query);
                                            if ($categories != Null) {
                                                foreach ($categories as $category) {
                                                $category_id=$category['id'];
                                            ?>
                                            <li class="pr-40"><a class="menu-title" href="catagories.php?cat_id=<?php echo $category_id?>"><?php echo $category['title']; ?></a>
                                                <ul>
                                                    <?php
                                                $query = "SELECT * from sub_categories Where category_id = '$category_id'";
                                                $sub_categories = db::getRecords($query);

                                                    if ($sub_categories != Null) {
                                                        foreach ($sub_categories as $sub_category) {
                                                        $sub_category_id=$sub_category['id'];
                                                    ?>
                                                    <li><a href="shop.php?sub_cat_id=<?php echo $sub_category_id?>"><?php echo $sub_category['title']?></a></li>

                                                    <?php }
                                                        }
                                                    ?>
                                                </ul>
                                            </li>
                                            <?php }
                                            }
                                        ?>
                                        </ul>
                                    </li>
                                    <li>
                                        <a href='privacy.php'>Datenschutzerklärung</a>
                                    </li>
                                    <li>
                                        <a href='term_condition.php'>Bedingung</a>
                                    </li>
                                    <li>
                                        <a href='contact.php'>Kontakt</a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                    <div class="hotline d-none d-lg-flex">
                        <img src="assets/imgs/theme/icons/icon-headphone.svg"  />
                        <p class="align-self-center"><a href="tel:07261/9749188">07261/9749188</a></p>
                    </div>
                    <div class="header-action-icon-2 d-block d-lg-none">
                        <div class="burger-icon burger-icon-white">
                            <span class="burger-icon-top"></span>
                            <span class="burger-icon-mid"></span>
                            <span class="burger-icon-bottom"></span>
                        </div>
                    </div>
                    <div class="header-action-right d-block d-lg-none">
                        <div class="header-action-2">
                            <div class="header-action-icon-2">
                                <a class="mini-cart-icon" href="#">
                                    <img alt="Nest" src="assets/imgs/theme/icons/icon-cart.svg" />
                                    <?php
                                            $query = "SELECT * FROM cart_temp WHERE user_id='$user_id'";
                                            $carts = db::getRecords($query);

                                            if ($carts) {
                                                $cart_count = count($carts);
                                                $total_amount = 0;
                                                foreach ($carts as $cart) {
                                                    $total_amount = $total_amount + $cart['total_price'];
                                                }
                                            }

                                            if ($carts) {
                                                ?>
                                        <span class="pro-count blue"><?php echo $cart_count; ?></span>
                                        <?php } else { ?>
                                        <span class="pro-count blue">0</span>
                                        <?php } ?>
                                    </a>
                                    <a href='cart.php'><span class="lable">Wagen</span></a>
                                <div class="cart-dropdown-wrap cart-dropdown-hm2">
                                    
                                     <?php
                                    if ($carts) {
                                        ?>
                                    
                                    <ul>
                                        <?php
                                            foreach ($carts as $cart) {
                                                $cart_id = $cart['id'];
                                                $product_id = $cart['product_id'];
                                                $product_quantity = $cart['quantity'];
                                                $product_size = $cart['size'];
                                                
                                                $query = "SELECT * FROM product_images WHERE product_id='$product_id'";
                                                $image = db::getRecord($query);

                                                $query = "SELECT * FROM products WHERE id='$product_id'";
                                                $product = db::getRecord($query);


                                                $query = "SELECT * FROM product_sizes WHERE size='$product_size' AND product_id='$product_id'";
                                                $size = db::getRecord($query);
                                                
                                                if ($product['sale'] == '1') {
                                                    $product_price = $size['price'] - ($size['price'] * $product['product_discount']/100);
                                                } else {
                                                    $product_price = $size['price'];
                                                }

                                                ?>
                                        
                                        
                                        
                                        
                                        
                                        <li>
                                            <div class="shopping-cart-img">
                                                <a href='shop.php'><img alt="Nest" src="assets/imgs/shop/thumbnail-3.jpg" /></a>
                                            </div>
                                            <div class="shopping-cart-title">
                                                <h4><a href='single_product.php?p_id=<?php echo $product['id'] ?>'><?php echo $product['product_title']; ?></a></h4>
                                                <h3><span><?php echo $product_quantity; ?> ×  </span>€ <?php echo $product_price; ?></h3>
                                            </div>
                                            <div class="shopping-cart-delete">
                                            <!-- <a href="#"><i class="fi-rs-cross-small"></i></a>-->
                                                <button type="button" onclick="remove_from_cart('<?php echo $cart_id; ?>')"><i class="fi-rs-cross-small"></i></button>
                                            </div>
                                        </li>
                                         <?php } ?>
                                        
                                        
                                        
                                        
                                        
                                    </ul>
                                    <div class="shopping-cart-footer">
                                        <div class="shopping-cart-total">
                                            <h4>Gesamt <span>€<?php echo $total_amount; ?></span></h4>
                                        </div>
                                        <div class="shopping-cart-button">
                                            <a href='cart.php'>Warenkorb anzeigen</a>
                                            <a class="mt-3" href='checkout.php'>Zur Kasse gehen</a>
                                        </div>
                                    </div>
                                    
                                    <?php } else { ?>
                                        <div class="d-flex justify-content-center">
                                            <h5>Warenkorb ist leer.</h5>
                                        </div>
                                        <?php
                                    } ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

<?php  } else {
?>
     <header class="header-area header-style-1 header-height-2">
        <div class="mobile-promotion">
            <span>Grand opening, <strong>up to 15%</strong> off all items. Only <strong>3 days</strong> left</span>
        </div>
        <div class="header-top header-top-ptb-1" style="background-color:#EFC205;">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-xl-3 col-lg-4 d-none d-lg-block">
                        <div class="header-info">
                            
                            
                            
                            <ul>
                                <li class="text-white">E-Mail : <a class="text-white" href="mailto:subathevan@sksupermarkt.de"> subathevan@sksupermarkt.de</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-4 d-none d-lg-block">
                        <div class="text-center">
                            <div id="news-flash" class="d-inline-block">
                                <ul>
                                    <li style="color:white;">100% Sichere Lieferung ohne Kontakt zum Kurier</li>

                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    <style>
                        
                          @media screen and (min-width: 320px) and (max-width: 500px) {
                                .sml_screen_justify {
                                        justify-content: center!important;
                                }
                            }
                        
                        
                    </style>
                    
                    
                    <div class="col-xl-3 col-lg-4 col-sm-12">
                        <div class="header-info header-info-right sml_screen_justify">
                            <div id="google_translate_element"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="header-middle header-middle-ptb-1 d-none d-lg-block">
            <div class="container">
                <div class="header-wrap px-5">
                    <div class="logo">
                        <a href='index.php'><img src="assets/logo-1.png" alt="logo" /></a>
                    </div>
                    <div class="header-right">
                        <div class="search-style-2 d-flex justify-content-center">
                            <form action="#">
                                <select class="select-active">
                                    <option>Alle Kategorien</option>
                                    <?php

                                $query = "SELECT * FROM categories";
                                $categories = db::getRecords($query);
                                if ($categories != NULL) {
                                    foreach ($categories as $category) {
                                        ?>
                                    <option value="<?php $category['id'] ?>"><?php echo $category['title'] ?></option>
                                    <?php }
                                } else { ?>
                                    <li>Keine Kategorien verfügbar</li>

                                    <?php } ?>
                                </select>
                                <input type="text" placeholder="Nach Elementen suchen..." />
                            </form>
                        </div>
                        <div class="header-action-right">
                            <div class="header-action-2" id="">
                                <div class="header-action-icon-2">
                                    <a class='mini-cart-icon' href='cart.php'>
                                        <img alt="Nest" src="assets/imgs/theme/icons/icon-cart.svg" />
                                        <?php
                                            $query = "SELECT * FROM cart_temp WHERE user_id='$user_id'";
                                            $carts = db::getRecords($query);

                                            if ($carts) {
                                                $cart_count = count($carts);
                                                $total_amount = 0;
                                                foreach ($carts as $cart) {
                                                    $total_amount = $total_amount + $cart['total_price'];
                                                }
                                            }

                                            if ($carts) {
                                                ?>
                                        <span class="pro-count blue"><?php echo $cart_count; ?></span>
                                        <?php } else { ?>
                                        <span class="pro-count blue">0</span>
                                        <?php } ?>
                                    </a>
                                    <a href='cart.php'><span class="lable">Wagen</span></a>

                                    <div class="cart-dropdown-wrap cart-dropdown-hm2">
                                        <?php
                                    if ($carts) {
                                        ?>
                                        <ul>
                                            <?php
                                            foreach ($carts as $cart) {
                                                $cart_id = $cart['id'];
                                                $product_id = $cart['product_id'];
                                                $product_quantity = $cart['quantity'];
                                                $product_size = $cart['size'];
                                                
                                                $query = "SELECT * FROM product_images WHERE product_id='$product_id'";
                                                $image = db::getRecord($query);

                                                $query = "SELECT * FROM products WHERE id='$product_id'";
                                                $product = db::getRecord($query);


                                                $query = "SELECT * FROM product_sizes WHERE size='$product_size' AND product_id='$product_id'";
                                                $size = db::getRecord($query);
                                                
                                                if ($product['sale'] == '1') {
                                                    $product_price = $size['price'] - ($size['price'] * $product['product_discount']/100);
                                                } else {
                                                    $product_price = $size['price'];
                                                }

                                                ?>
                                            <li>
                                                <div class="shopping-cart-img">
                                                    <a href='single_product.php?p_id=<?php echo $product['id'] ?>'><img alt="Nest" src="./admin/uploads/products/<?php echo $image['product_image_name']; ?>" /></a>
                                                </div>
                                                <div class="shopping-cart-title">
                                                    <h4><a href='single_product.php?p_id=<?php echo $product['id'] ?>'><?php echo $product['product_title']; ?></a></h4>
                                                    <h4><span><?php echo $product_quantity; ?> × </span>€ <?php echo $product_price; ?></h4>
                                                </div>
                                                <div class="shopping-cart-delete">
                                                    <button type="button" onclick="remove_from_cart('<?php echo $cart_id; ?>')"><i class="fi-rs-cross-small"></i></button>
                                                </div>
                                            </li>
                                            <?php } ?>
                                        </ul>

                                        <div class="shopping-cart-footer">
                                            <div class="shopping-cart-total">
                                                <h4>Gesamt <span>€<?php echo $total_amount; ?></span></h4>
                                            </div>
                                            <div class="shopping-cart-button">
                                                <a class='outline mb-3' href='cart.php'>Warenkorb anzeigen</a>
                                                <a href='checkout.php'>Zur Kasse gehen</a>
                                            </div>
                                        </div>
                                        <?php } else { ?>
                                        <div class="d-flex justify-content-center">
                                            <h5>Warenkorb ist leer.</h5>
                                        </div>
                                        <?php
                                    } ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="header-bottom header-bottom-bg-color sticky-bar">
            <div class="container">
                <div class="header-wrap header-space-between position-relative">
                    <!--<div class="logo logo-width-1 d-block d-lg-none">-->
                    <!--    <a href='index.php'><img src="assets/logo-1.png" alt="logo" /></a>-->
                    <!--</div>-->




                    <div class="header-nav d-none d-lg-flex">
                        <div class="main-categori-wrap d-none d-lg-block">
                            <a class="categories-button-active" href="#">
                                <span class="fi-rs-apps"></span> <span class="et">Durchsuchen</span> Alle Kategorien
                                <i class="fi-rs-angle-down"></i>
                            </a>
                            <div class="categories-dropdown-wrap categories-dropdown-active-large font-heading">
                                <div class="d-flex categori-dropdown-inner">
                                    <?php
                                    $query = "SELECT * FROM categories";
                                    $categories = db::getRecords($query);

                                    if ($categories != NULL) {
                                        $count = 0;
                                        $totalCategories = count($categories);

                                        foreach ($categories as $category) {
                                            if ($count % 5 == 0) {
                                                // Start a new column after every 5 categories
                                                if ($count > 0) {
                                                    echo '</ul>';
                                                }
                                                echo '<ul' . ($count + 5 >= $totalCategories ? ' class="end"' : '') . '>';
                                            }
                                            ?>
                                    <li>
                                        <a href='shop.php?cat_id=<?php echo $category['id']; ?>'><img class="rounded" src="admin/uploads/categories/<?php echo $category['image_name'] ?>" alt=""> <?php echo $category['title'] ?></a>
                                    </li>
                                    <?php
                                            $count++;
                                        }

                                        // Close the last ul tag
                                        echo '</ul>';
                                    } else {
                                        echo '<ul><li>Keine Kategorien verfügbar</li></ul>';
                                    }
                                    ?>
                                </div>
                                
                                
                            </div>
                        </div>
                        <div class="main-menu main-menu-padding-1 main-menu-lh-2 d-none d-lg-block font-heading">
                            <nav>
                                <ul>
                                    <li>
                                        <a href='index.php'>Heimat</a>
                                    </li>
                                    <li>
                                        <a href='about.php'>Über</a>
                                    </li>
                                    <li>
                                        <a href='shop.php'>Laden</a>
                                    </li>
                                    <li class="position-static">
                                        <a href="catagories.php">Populäre Kategorien<i class="fi-rs-angle-down"></i></a>
                                        <ul class="mega-menu">

                                            <?php
                                            $query = "SELECT * FROM categories";
                                            $categories = db::getRecords($query);
                                            if ($categories != Null) {
                                                foreach ($categories as $category) {
                                                $category_id=$category['id'];
                                            ?>
                                            <li class="pr-40"><a class="menu-title" href="catagories.php?cat_id=<?php echo $category_id?>"><?php echo $category['title']; ?></a>
                                                <ul>
                                                    <?php
                                                $query = "SELECT * from sub_categories Where category_id = '$category_id'";
                                                $sub_categories = db::getRecords($query);

                                                    if ($sub_categories != Null) {
                                                        foreach ($sub_categories as $sub_category) {
                                                        $sub_category_id=$sub_category['id'];
                                                    ?>
                                                    <li><a href="shop.php?sub_cat_id=<?php echo $sub_category_id?>"><?php echo $sub_category['title']?></a></li>

                                                    <?php }
                                                        }
                                                    ?>
                                                </ul>
                                            </li>
                                            <?php }
                                            }
                                        ?>
                                        </ul>
                                    </li>
                                    <li>
                                        <a href='privacy.php'>Datenschutzerklärung</a>
                                    </li>
                                    <li>
                                        <a href='term_condition.php'>Bedingung</a>
                                    </li>
                                    <li>
                                        <a href='contact.php'>Kontakt</a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                    <div class="hotline d-none d-lg-flex">
                        <img src="assets/imgs/theme/icons/icon-headphone.svg"  />
                        <p class="align-self-center"><a href="tel:07261/9749188">07261/9749188</a></p>
                    </div>
                    <div class="header-action-icon-2 d-block d-lg-none">
                        <div class="burger-icon burger-icon-white">
                            <span class="burger-icon-top"></span>
                            <span class="burger-icon-mid"></span>
                            <span class="burger-icon-bottom"></span>
                        </div>
                    </div>
                    <div class="header-action-right d-block d-lg-none">
                        <div class="header-action-2">
                            <div class="header-action-icon-2">
                                <a class="mini-cart-icon" href="#">
                                    <img alt="Nest" src="assets/imgs/theme/icons/icon-cart.svg" />
                                    <?php
                                            $query = "SELECT * FROM cart_temp WHERE user_id='$user_id'";
                                            $carts = db::getRecords($query);

                                            if ($carts) {
                                                $cart_count = count($carts);
                                                $total_amount = 0;
                                                foreach ($carts as $cart) {
                                                    $total_amount = $total_amount + $cart['total_price'];
                                                }
                                            }

                                            if ($carts) {
                                                ?>
                                        <span class="pro-count blue"><?php echo $cart_count; ?></span>
                                        <?php } else { ?>
                                        <span class="pro-count blue">0</span>
                                        <?php } ?>
                                    </a>
                                    <a href='cart.php'><span class="lable">Wagen</span></a>
                                <div class="cart-dropdown-wrap cart-dropdown-hm2">
                                    
                                     <?php
                                    if ($carts) {
                                        ?>
                                    
                                    <ul>
                                        <?php
                                            foreach ($carts as $cart) {
                                                $cart_id = $cart['id'];
                                                $product_id = $cart['product_id'];
                                                $product_quantity = $cart['quantity'];
                                                $product_size = $cart['size'];
                                                
                                                $query = "SELECT * FROM product_images WHERE product_id='$product_id'";
                                                $image = db::getRecord($query);

                                                $query = "SELECT * FROM products WHERE id='$product_id'";
                                                $product = db::getRecord($query);


                                                $query = "SELECT * FROM product_sizes WHERE size='$product_size' AND product_id='$product_id'";
                                                $size = db::getRecord($query);
                                                
                                                if ($product['sale'] == '1') {
                                                    $product_price = $size['price'] - ($size['price'] * $product['product_discount']/100);
                                                } else {
                                                    $product_price = $size['price'];
                                                }

                                                ?>
                                        
                                        
                                        
                                        
                                        
                                        <li>
                                            <div class="shopping-cart-img">
                                                <a href='shop.php'><img alt="Nest" src="assets/imgs/shop/thumbnail-3.jpg" /></a>
                                            </div>
                                            <div class="shopping-cart-title">
                                                <h4><a href='single_product.php?p_id=<?php echo $product['id'] ?>'><?php echo $product['product_title']; ?></a></h4>
                                                <h3><span><?php echo $product_quantity; ?> ×  </span>€ <?php echo $product_price; ?></h3>
                                            </div>
                                            <div class="shopping-cart-delete">
                                            <!-- <a href="#"><i class="fi-rs-cross-small"></i></a>-->
                                                <button type="button" onclick="remove_from_cart('<?php echo $cart_id; ?>')"><i class="fi-rs-cross-small"></i></button>
                                            </div>
                                        </li>
                                         <?php } ?>
                                        
                                        
                                        
                                        
                                        
                                    </ul>
                                    <div class="shopping-cart-footer">
                                        <div class="shopping-cart-total">
                                            <h4>Gesamt <span>€<?php echo $total_amount; ?></span></h4>
                                        </div>
                                        <div class="shopping-cart-button">
                                            <a href='cart.php'>Warenkorb anzeigen</a>
                                            <a class="mt-3" href='checkout.php'>Zur Kasse gehen</a>
                                        </div>
                                    </div>
                                    
                                    <?php } else { ?>
                                        <div class="d-flex justify-content-center">
                                            <h5>Warenkorb ist leer.</h5>
                                        </div>
                                        <?php
                                    } ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
<?php }  ?>