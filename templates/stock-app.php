<?php
/**
 * Stock app page. Served by inc/stock-app.php at /stock/.
 *
 * @package nss-laptop-parts
 */
if ( ! defined( 'ABSPATH' ) ) exit;

$uri  = get_stylesheet_directory_uri();
$user = wp_get_current_user();
$can  = nss_stock_can();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>NSS Stock</title>
<meta name="robots" content="noindex, nofollow">
<meta name="theme-color" content="#ffffff">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-title" content="NSS Stock">
<link rel="manifest" href="<?php echo esc_url( nss_stock_url() . 'app.webmanifest' ); ?>">
<link rel="apple-touch-icon" href="<?php echo esc_url( $uri . '/assets/stock-app/icon-180.png' ); ?>">
<link rel="icon" type="image/png" href="<?php echo esc_url( $uri . '/assets/stock-app/icon-192.png' ); ?>">
<link rel="stylesheet" href="<?php echo esc_url( nss_stock_asset( '/css/stock-app.css' ) ); ?>">
</head>
<body>
<?php if ( ! $can ) : ?>
<main class="gate">
    <img src="<?php echo esc_url( $uri . '/assets/stock-app/icon-192.png' ); ?>" width="64" height="64" alt="">
    <h1>NSS Stock</h1>
    <?php if ( $user->ID ) : ?>
        <p>You are signed in as <?php echo esc_html( $user->display_name ); ?>. This account can't change stock.</p>
        <a class="btn btn-main" href="<?php echo esc_url( wp_logout_url( nss_stock_url() ) ); ?>">Use another account</a>
    <?php else : ?>
        <p>Sign in to see and change the stock.</p>
        <?php
        wp_login_form( array(
            'redirect'       => nss_stock_url(),
            'label_username' => 'Username or email',
            'label_password' => 'Password',
            'label_remember' => 'Keep me signed in on this phone',
            'label_log_in'   => 'Sign in',
            'value_remember' => true,
        ) );
        ?>
        <a class="quiet" href="<?php echo esc_url( wp_lostpassword_url( nss_stock_url() ) ); ?>">Forgot the password?</a>
    <?php endif; ?>
</main>
<?php else : ?>
<header class="top">
    <div class="wrap">
        <div class="top-line">
            <h1 class="sr">NSS Stock</h1>
            <nav class="tabs" aria-label="Sections">
                <a href="#stock" id="tab-stock" aria-current="page">Stock</a>
                <a href="#orders" id="tab-orders">Orders</a>
            </nav>
            <details class="menu">
                <summary aria-label="Menu"><?php echo esc_html( mb_strtoupper( mb_substr( $user->display_name, 0, 1 ) ) ); ?></summary>
                <div class="menu-box">
                    <p><?php echo esc_html( $user->display_name ); ?></p>
                    <a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>" target="_blank" rel="noopener">Open the website</a>
                    <a href="<?php echo esc_url( wp_logout_url( nss_stock_url() ) ); ?>">Sign out</a>
                </div>
            </details>
        </div>
        <label class="search">
            <span class="sr" id="q-label">Find a part</span>
            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m16.5 16.5 4 4"/></svg>
            <input type="search" id="q" placeholder="Find by name, model or code" autocomplete="off" autocapitalize="off" spellcheck="false" enterkeyhint="search">
        </label>
        <div class="chips" id="chips" role="group" aria-label="Show"></div>
    </div>
</header>

<main class="wrap">
    <p class="count" id="count" role="status"></p>
    <ul class="list" id="list" aria-busy="true"></ul>
    <div class="empty" id="empty" hidden></div>
    <button type="button" class="btn older" id="older" hidden>Show older orders</button>
</main>

<button type="button" class="btn btn-main add" id="add"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>Add a part</button>

<dialog class="sheet" id="sheet" aria-labelledby="sheet-title">
    <form id="form" novalidate>
        <header class="sheet-top">
            <button type="button" class="icon" id="close" aria-label="Close"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg></button>
            <h2 id="sheet-title">Add a part</h2>
            <a class="quiet" id="view" target="_blank" rel="noopener" hidden>View</a>
        </header>
        <div class="sheet-body">
            <p class="error error-top" id="error" role="alert" hidden></p>

            <div class="field photos" data-field="photo">
                <h3>Photos</h3>
                <ul class="photo-list" id="photo-list"></ul>
                <label class="photo-add" id="photo-add">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 8h3l1.5-2.5h7L17 8h3v11H4z"/><circle cx="12" cy="13" r="3.5"/></svg>
                    <span>Add photos</span>
                    <input type="file" id="photo" accept="image/*" multiple>
                </label>
                <small>The main photo is the one customers and Google see first. Use a clear photo of the part, with no logo, text or phone number on it.</small>
            </div>

            <div class="field" data-field="name">
                <label for="name">Part name</label>
                <textarea id="name" rows="2" maxlength="150" placeholder="Dell Inspiron 3511 Laptop Screen 15.6 inch FHD"></textarea>
                <small>Brand, laptop model, part, size.</small>
            </div>

            <div class="field" data-field="category">
                <label for="category">Category</label>
                <select id="category"></select>
            </div>

            <div class="pair">
                <div class="field" data-field="price">
                    <label for="price">Selling price</label>
                    <span class="money"><input type="text" id="price" inputmode="decimal" autocomplete="off"></span>
                </div>
                <div class="field" data-field="mrp">
                    <label for="mrp">MRP <i>optional</i></label>
                    <span class="money"><input type="text" id="mrp" inputmode="decimal" autocomplete="off"></span>
                </div>
            </div>

            <div class="field" data-field="qty">
                <label for="qty">How many do you have?</label>
                <div class="qty">
                    <button type="button" class="step" data-qty="-1" aria-label="One less">&minus;</button>
                    <input type="text" id="qty" inputmode="numeric" autocomplete="off">
                    <button type="button" class="step" data-qty="1" aria-label="One more">+</button>
                </div>
                <small>The count goes down by itself when the website sells one. Leave it empty if you don't count this part.</small>
            </div>

            <label class="switch-row" id="in-row">
                <span>In stock</span>
                <input type="checkbox" role="switch" id="in_stock" class="switch">
            </label>

            <label class="switch-row" data-field="live">
                <span>Show on the website</span>
                <input type="checkbox" role="switch" id="live" class="switch">
            </label>

            <details class="more" id="more">
                <summary>More details</summary>
                <div class="field" data-field="fits">
                    <label for="fits">Fits these laptop models</label>
                    <textarea id="fits" rows="2" placeholder="HP 15s-du0094tu, Dell Inspiron 3511"></textarea>
                    <small>Put a comma between models. Customers who search their model will find this part.</small>
                </div>
                <div class="field" data-field="description">
                    <label for="description">Description</label>
                    <textarea id="description" rows="5"></textarea>
                    <small id="description-note" hidden>This description has special formatting, so it can only be changed in WordPress.</small>
                </div>
                <div class="field" data-field="sku">
                    <label for="sku">Part code (SKU)</label>
                    <input type="text" id="sku" autocomplete="off" autocapitalize="characters" spellcheck="false">
                    <small id="sku-note">Leave it empty and we make one.</small>
                </div>
                <div class="field" data-field="barcode">
                    <label for="barcode">Barcode number</label>
                    <input type="text" id="barcode" inputmode="numeric" autocomplete="off">
                </div>
            </details>

            <button type="button" class="remove" id="remove" hidden>Remove this part</button>

            <section class="log" id="log" hidden>
                <h3>Changes</h3>
                <ul></ul>
            </section>
        </div>
        <footer class="sheet-foot"><button type="submit" class="btn btn-main" id="save">Save</button></footer>
    </form>
</dialog>

<dialog class="ask" id="ask" aria-labelledby="ask-title" aria-describedby="ask-text">
    <h2 id="ask-title">Remove this part?</h2>
    <p class="ask-name" id="ask-name"></p>
    <p id="ask-text">It leaves the website and the Google feed. You can bring it back for <?php echo (int) EMPTY_TRASH_DAYS; ?> days, then it is deleted for good. If it is only out of stock, keep it and set the count to 0.</p>
    <p class="error" id="ask-error" role="alert" hidden></p>
    <div class="pair">
        <button type="button" class="btn" id="ask-no">Keep it</button>
        <button type="button" class="btn btn-main" id="ask-yes">Remove</button>
    </div>
</dialog>

<dialog class="sheet" id="order" aria-labelledby="order-title">
    <div class="sheet-in">
        <header class="sheet-top">
            <button type="button" class="icon" id="order-close" aria-label="Close"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg></button>
            <h2 id="order-title"></h2>
        </header>
        <div class="sheet-body" id="order-body"></div>
        <footer class="sheet-foot pair" id="order-foot">
            <a class="btn" id="order-call">Call</a>
            <a class="btn" id="order-wa" target="_blank" rel="noopener">WhatsApp</a>
        </footer>
    </div>
</dialog>

<div class="toast" id="toast" role="status" hidden></div>

<script>window.nssStock=<?php
echo wp_json_encode( array(
    'api'    => rest_url( 'nss/v1/stock' ),
    'nonce'  => wp_create_nonce( 'wp_rest' ),
    'renew'  => admin_url( 'admin-ajax.php?action=rest-nonce' ),
    'login'  => nss_stock_url(),
    'photos' => NSS_STOCK_PHOTOS,
), JSON_HEX_TAG | JSON_HEX_AMP );
?>;</script>
<script src="<?php echo esc_url( nss_stock_asset( '/js/stock-app.js' ) ); ?>"></script>
<?php endif; ?>
</body>
</html>
