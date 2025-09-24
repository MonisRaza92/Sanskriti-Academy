<div class="ccontainer-fluid navbar-container">
    <div class="container navbar">

        <div class="img-container">
            <?php if (isset($_SESSION['user']) && isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <button id="adminMenuOpenBtn" class="btn d-lg-none"><i style="font-size: 30px;" class="fa-solid fa-bars"></i></button>
            <?php endif; ?>
            <a href="?url=">
                <img style="height:45px;" src="assets/images/Logos/header-logo.jpg" alt="Brand Logo" />
            </a>
        </div>

        <div class="menu-container">
            <div class="nav-links">
                <?php if (isset($_SESSION['user']) && isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                    <a class="nav-link d-none d-lg-block" href="?url=admin"><i class="fa-solid fa-chart-simple"></i></a>
                <?php else: ?>
                    <a class="nav-link d-none" href="?url=student"><i class="fa-solid fa-chart-line"></i></a>
                <?php endif; ?>
            </div>
            <div class="login-btn" style=" display: flex; justify-content: flex-end; align-items: center;">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php if (isset($_GET['url']) && $_GET['url'] === 'account'): ?>
                        <a class="btn" href="?url=logout">
                            Logout <i class="fa-solid fa-right-from-bracket"></i>
                        </a>
                    <?php else: ?>
                        <!-- Desktop nav-btns -->
                        <div class="nav-btns d-none d-md-block">
                            <a class="btn me-2 <?php echo empty($courses) ? 'd-none' : ''; ?> <?php if (isset($_GET['url']) && $_GET['url'] === 'courses'): ?>d-none<?php endif; ?>" href="?url=courses">COURSES</a>
                            <a class="btn me-2 <?php echo empty($notes) ? 'd-none' : ''; ?> <?php if (isset($_GET['url']) && $_GET['url'] === 'notes'): ?>d-none<?php endif; ?>" href="?url=notes">NOTES</a>
                            <a class="btn me-2 <?php echo empty($blogs) ? 'd-none' : ''; ?> <?php if (isset($_GET['url']) && $_GET['url'] === 'blogs'): ?>d-none<?php endif; ?>" href="?url=blogs">BLOGS</a>
                        </div>
                        <a class="btn accountBtn" href="?url=account">
                            <img src="<?php echo htmlspecialchars($_SESSION['user']['profile_image'] ?? 'assets/images/Icons/user.webp'); ?>" alt="Profile Image" class="img-fluid">
                        </a>
                        <!-- Mobile menu open button -->

                    <?php endif; ?>
                <?php else: ?>
                    <a class="btn" href="login">
                        Login <i class="fa-solid fa-right-to-bracket"></i>
                    </a>
                <?php endif; ?>
                <button id="mobile-menu-btn" class="mobile-menu-btn btn d-lg-none"><i style="font-size: 30px;" class="fa-solid fa-bars"></i></button>
            </div>

        </div>

    </div>
</div>

<!-- Mobile Menu -->
<div class="mobile-menu" id="mobileMenu">
    <div class="userInfoAndLogin">
        <div class="user-info mb-4">
            <?php if (isset($_SESSION['user_id'])): ?>
                <img src="<?php echo htmlspecialchars($_SESSION['user']['profile_image'] ?? 'assets/images/Icons/user.webp'); ?>" alt="Profile Image" class="img-fluid mb-2" style="max-width:60px;">
                <div class="user-info-container">
                    <h2><?php echo htmlspecialchars($_SESSION['user']['name']); ?></h2>
                    <p><?php $email = $_SESSION['user']['email'] ?? '';
                        echo htmlspecialchars(strlen($email) > 20 ? substr($email, 0, 20) . '...' : $email); ?> </p>
                    <a class="btn btn-sm btn-primary" href="?url=account">Account</a>
                </div>
            <?php else: ?>
                <div class="if-not-login">
                    <i class="fa-solid fa-user"></i>
                    <div class="not-login-text">
                        <h2>Welcome Guest</h2>
                        <p>Please login account</p>
                        <a class="btn btn-sm btn-primary" href="?url=login">Login <i class="fa-solid fa-right-to-bracket"></i></a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Mobile Nav Buttons -->
    <div class="nav-btns flex-column gap-2">
        <a class="btn w-100 text-start fw-bold border-1 border-secondary-subtle rounded-1 mt-2 fs-5" href="?url=courses">COURSES</a>
        <a class="btn w-100 text-start fw-bold border-1 border-secondary-subtle rounded-1 mt-2 fs-5" href="?url=notes">NOTES</a>
        <a class="btn w-100 text-start fw-bold border-1 border-secondary-subtle rounded-1 mt-2 fs-5" href="?url=blogs">BLOGS</a>
        <a class="btn w-100 text-start fw-bold border-1 border-secondary-subtle rounded-1 mt-2 fs-5" href="?url=privacy-policy">PRIVACY POLICY</a>
        <a class="btn w-100 text-start fw-bold border-1 border-secondary-subtle rounded-1 mt-2 fs-5" href="?url=terms-and-conditions">TERMS & CONDI..</a>
    </div>
</div>