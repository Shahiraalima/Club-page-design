<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>SGIPC</title>
    <link rel="stylesheet" href="assets/css/main.css">
    <script src="https://kit.fontawesome.com/51da783424.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css" />
</head>

<body>
    <!-- Navigation Bar with Club Logo -->
    <header>
        <nav>
            <span><a href="#" class="logo-heading">SGIPC</a></span>
            <input type="checkbox" id="click">
            <label for="click" class="menu-btn"><i class="fas fa-bars"></i></label>
            <ul>
                <li><a href="#hero" class="nav-link active">Home</a></li>
                <li><a href="#countdown" class="nav-link">Contests</a></li>
                <li><a href="#leaderboard" class="nav-link">Leaderboard</a></li>
                <li><a href="#events" class="nav-link">Events</a></li>
                <li><a href="#blogs" class="nav-link">Blogs</a></li>
                <li><a href="#about" class="nav-link">About</a></li>
                <li><a href="#" class="nav-link" onclick="openModal('login'); return false;">Login</a></li>
                <li><a href="#" class="nav-link" onclick="openModal('register'); return false;">Register</a></li>
            </ul>
            <!-- <Button class="join">Join</Button> -->
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <img src="images/sgipc.png" class="bg-image">
        <img src="./images/codeforces.png" class="node cf">
        <img src="./images/codechef.png" class="node cc">
        <img src="./images/leetcode.png" class="node lc">
        <img src="./images/atcoder.png" class="node ac">
        <img src="./images/toph.png" class="node toph">
        <img src="./images/hackerrank.png" class="node hr">
        <img src="./images/cses.png" class="node cses">
        <img src="./images/spoj.png" class="node spoj">
        <img src="./images/lightoj.png" class="node lo">
        <img src="./images/uva.png" class="node uva">

        <div class="overlay">
            <div class="hero-content">
                <p class="sgipc">SGIPC</p>
                <p class="sgipc-sub">A strong community of Competitive Programming enthusiasts at KUET</p>
            </div>
        </div>
    </section>

    <!-- Countdown for next contest -->
    <section class="countdown">
        <div>
            <div class="header"><i class="fas fa-clock" style="font-size: 1.5rem;"></i> Next Contest </div>
            <div class="subheader">SGIPC Monthly Contest #24</div>
            <div class="timer">
                <div class="box">
                    <div class="value">00</div>
                    <div class="label">Days</div>
                </div>
                <div class="box">
                    <div class="value">00</div>
                    <div class="label">Hours</div>
                </div>
                <div class="box">
                    <div class="value">00</div>
                    <div class="label">Minutes</div>
                </div>
                <div class="box">
                    <div class="value">00</div>
                    <div class="label">Seconds</div>
                </div>
            </div>
            <button class="reg-btn">Register Now</button>
            <button class="view">View all contests <i class="fas fa-arrow-right"></i></button>
        </div>
    </section>

    <!-- Leaderboard section -->
    <section class="leaderboard">
        <div>
            <div class="header">Club Leaderboard</div>
            <div class="subheader">Members’ Performance Based on Practice Activity</div>
            <div class="table-container">
                <table class="container">
                    <thead>
                        <tr>
                            <th>Rank</th>
                            <th>Name</th>
                            <th>Handle</th>
                            <th>Rating</th>
                            <th>Solved</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>Shahira alima</td>
                            <td>a.ruby</td>
                            <td>1216</td>
                            <td>345</td>
                        </tr>

                        <tr>
                            <td>1</td>
                            <td>Shahira alima</td>
                            <td>a.ruby</td>
                            <td>1216</td>
                            <td>345</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <button class="view">View Full Leaderboard <i class="fas fa-arrow-right"></i></button>
        </div>
    </section>

    <!-- Events & Workshops -->
    <section class="events">
        <div>
            <div class="header">Events & Workshops</div>

            <div class="swiper">
                <div class="swiper-wrapper">
                    <div class="cards swiper-slide">
                        <div class="card-top">
                            <span class="badge">Workshop</span>
                            <span class="when">Past</span>
                        </div>
                        <div class="event-title">
                            <h2>Data Structures</h3>
                        </div>
                        <div class="event-details">
                            <p><i class="far fa-calendar"></i>2026-04-17</p>
                            <p><i class="fa-light fa-clock"></i> 2 hours</p>
                        </div>
                        <button class="register-btn">View</button>
                    </div>

                    <div class="cards swiper-slide">
                        <div class="card-top">
                            <span class="badge">Workshop</span>
                            <span class="when">Past</span>
                        </div>
                        <div class="event-title">
                            <h2>Recursion, Binary Search, Bit Hacks</h3>
                        </div>
                        <div class="event-details">
                            <p><i class="fa-light fa-calendar"></i> 2026-02-16</p>
                            <p><i class="fa-light fa-clock"></i> 3 hours</p>
                        </div>
                        <button class="register-btn">View</button>
                    </div>

                    <div class="cards swiper-slide">
                        <div class="card-top">
                            <span class="badge">Workshop</span>
                            <span class="when">Past</span>
                        </div>
                        <div class="event-title">
                            <h2>Number Theory</h3>
                        </div>
                        <div class="event-details">
                            <p><i class="fa-light fa-calendar"></i>2026-01-06</p>
                            <p><i class="fa-light fa-clock"></i> 3 hours</p>
                        </div>
                        <button class="register-btn">View</button>
                    </div>

                    <div class="cards swiper-slide">
                        <div class="card-top">
                            <span class="badge">Event</span>
                            <span class="when">Past</span>
                        </div>
                        <div class="event-title">
                            <h2>SGIPC GENESIS</h3>
                        </div>
                        <div class="event-details">
                            <p><i class="fa-light fa-calendar"></i> 2025-09-12</p>
                            <p><i class="fa-light fa-clock"></i></i> 3 hours</p>
                        </div>
                        <button class="register-btn">View</button>
                    </div>

                    <div class="cards swiper-slide">
                        <div class="card-top">
                            <span class="badge">Event</span>
                            <span class="when">Past</span>
                        </div>
                        <div class="event-title">
                            <h2>SGIPC GENESIS</h3>
                        </div>
                        <div class="event-details">
                            <p><i class="fa-light fa-calendar"></i> 2025-09-12</p>
                            <p><i class="fa-light fa-clock"></i></i> 3 hours</p>
                        </div>
                        <button class="register-btn">View</button>
                    </div>

                    <div class="cards swiper-slide">
                        <div class="card-top">
                            <span class="badge">Event</span>
                            <span class="when">Past</span>
                        </div>
                        <div class="event-title">
                            <h2>SGIPC GENESIS</h3>
                        </div>
                        <div class="event-details">
                            <p><i class="fa-light fa-calendar"></i> 2025-09-12</p>
                            <p><i class="fa-light fa-clock"></i></i> 3 hours</p>
                        </div>
                        <button class="register-btn">View Details</button>
                    </div>
                </div>

                <div class="swiper-pagination"></div>
                <div class="swiper-button-prev"></div>
                <div class="swiper-button-next"></div>
            </div>

            <button class="view">View More <i class="fas fa-arrow-right"></i></button>
        </div>
    </section>

    <section class="blogs">
        <div>
            <div class="header">Blogs & Resources</div>
            <div>
                nothing yet
            </div>
        </div>
    </section>

    <!-- Team section -->
    <section class="team">
        <div>
            <div class="header"> Meet the Team </div>
            <div class="subheader"> Current Executive Panel </div>
            <div class="cards-container">
                <div class="cards first">
                    <div>
                        <div>ND</div>
                        <p>Niloy Das</p>
                        <p>President</p>
                    </div>
                    <div>
                        <div>TH</div>
                        <p>Md. Tanjimul Hasan</p>
                        <p>Vice President</p>
                    </div>
                    <div>
                        <div>KU</div>
                        <p>Shah Md Khalil Ullah</p>
                        <p>Vice President</p>
                    </div>
                    <div>
                        <div>IM</div>
                        <p>Khadimul Islam Mahi</p>
                        <p>General Secretary</p>
                    </div>
                    <div>
                        <div>DS</div>
                        <p>Mohammad Abu Daud Sharif</p>
                        <p>Assistant General Secretary</p>
                    </div>
                    <div>
                        <div>AM</div>
                        <p>Kazi Rifat Al Muin</p>
                        <p>Assistant General Secretary</p>
                    </div>
                    <div>
                        <div>UF</div>
                        <p>Md Umar Faruk</p>
                        <p>Treasurer</p>
                    </div>
                </div>
                <div class="cards second">
                    <div>
                        <div>ND</div>
                        <p>Niloy Das</p>
                        <p>President</p>
                    </div>
                    <div>
                        <div>TH</div>
                        <p>Md. Tanjimul Hasan</p>
                        <p>Vice President</p>
                    </div>
                    <div>
                        <div>KU</div>
                        <p>Shah Md Khalil Ullah</p>
                        <p>Vice President</p>
                    </div>
                    <div>
                        <div>IM</div>
                        <p>Khadimul Islam Mahi</p>
                        <p>General Secretary</p>
                    </div>
                    <div>
                        <div>DS</div>
                        <p>Mohammad Abu Daud Sharif</p>
                        <p>Assistant General Secretary</p>
                    </div>
                    <div>
                        <div>AM</div>
                        <p>Kazi Rifat Al Muin</p>
                        <p>Assistant General Secretary</p>
                    </div>
                    <div>
                        <div>UF</div>
                        <p>Md Umar Faruk</p>
                        <p>Treasurer</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Quick Links Section -->
    <section class="quick-section">
        <div class="divider"></div>
        <div class="quick">
            <div class="quick-logo">
                <img src="./images/sgipc.png" width="65px">
                <p>SGIPC</p>
            </div>
            <div class="quick-box">
                <ul>
                    <li class="header">About us</li>
                    <li><a href="#">Home</a></li>
                    <li><a href="#">Community</a></li>
                    <li><a href="#">About</a></li>
                </ul>
                <ul>
                    <li class="header">Support</li>
                    <li><a href="javascript:void(0)" onclick="openModal('contact'); return false;">Contact</a></li>
                    <li><a href="#">FAQs</a></li>
                    <li><a href="#">Terms</a></li>
                </ul>
                <ul>
                    <li class="header">Follow us</li>
                    <li><a href="#">Email</a></li>
                    <li><a href="#">Facebook</a></li>
                    <li><a href="#">LinkedIn</a></li>
                </ul>
            </div>
        </div>
    </section>

    <!-- footer section -->
    <footer>
        <p>© 2026 SGIPC. All rights reserved</p>
        <ul>
            <li style="margin-right: 15px;"><a href="#">Privacy Policy</a></li>
            <li><a href="#">Terms of Service</a></li>
        </ul>
    </footer>

    <!-- Modal Backdrop -->
    <div id="modalBackdrop" class="modal-backdrop"></div>

    <!-- Login Modal -->
    <div id="loginModal" class="modal">
        <div class="modal-content">
            <button class="close-btn" onclick="closeModal('login')">&times;</button>
            <h2>Login</h2>
            <form action="login.php" method="POST">
                <div>
                    <label>Email</label>
                    <input type="email" placeholder="Enter your email" name="email" required>
                </div>
                <div>
                    <label>Password</label>
                    <input type="password" placeholder="Enter your password" name="password" required>
                </div>
                <button type="submit" class="submit-btn">Login</button>
            </form>
            <p class="modal-footer">Don't have an account? <a href="#" onclick="switchModal('register'); return false;">Register</a></p>
        </div>
    </div>

    <!-- Register Modal -->
    <div id="registerModal" class="modal">
        <div class="modal-content">
            <button class="close-btn" onclick="closeModal('register')">&times;</button>
            <h2>Create Your Account</h2>
            <form action="register.php" method="POST">
                <div>
                    <label>Username</label>
                    <input type="text" name="username" placeholder="Enter your username" value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>" required>
                </div>
                <div>
                    <label>Full Name</label>
                    <input type="text" name="fullname" placeholder="Enter your full name" value="<?php echo htmlspecialchars($_POST['fullname'] ?? ''); ?>">
                </div>
                <div>
                    <label>Email</label>
                    <input type="email" name="email" placeholder="Enter your email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                </div>
                <div>
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Enter your password" required>
                </div>
                <button type="submit" name="register-btn" class="submit-btn">Register</button>
            </form>
            <p class="modal-footer">Already have an account? <a href="#" onclick="switchModal('login'); return false;">Login</a></p>
        </div>
    </div>

    <!-- Contact Modal -->
    <div id="contactModal" class="modal">
        <div class="modal-content">
            <button class="close-btn" onclick="closeModal('contact')">&times;</button>
            <h2>Contact Us</h2>
            <form action="contact.php" method="POST">
                <div>
                    <label>Name</label>
                    <input type="text" placeholder="Enter your name" name="name" required>
                </div>
                <div>
                    <label>Email</label>
                    <input type="email" placeholder="Enter your email" name="email" required>
                </div>
                <div>
                    <label>Subject</label>
                    <input type="text" placeholder="Enter subject" name="subject" required>
                </div>
                <div>
                    <label>Message</label>
                    <textarea placeholder="Enter your message" rows="4" name="message" required></textarea>
                </div>
                <button type="submit" class="submit-btn">Send Message</button>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js"></script>
    <script>
        <?php echo file_get_contents('assets/js/script.js'); ?>
    </script>
</body>

</html>