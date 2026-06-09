<?php
session_start();
include 'config/database.php';

$is_logged_in = isset($_SESSION['user_id']);
$username = $is_logged_in ? $_SESSION['username'] : '';

$fetchQuery = "SELECT lb.*, u.username, @rank := @rank + 1 AS rank FROM leaderboard lb LEFT JOIN users u USING(user_id) CROSS JOIN (SELECT @rank := 0) r ORDER BY rank ASC LIMIT 10";

$table = mysqli_query($connection, $fetchQuery);

$nextContestQuery = "SELECT * FROM contests WHERE start_at > NOW() ORDER BY start_at ASC LIMIT 1";
$nextContestResult = mysqli_query($connection, $nextContestQuery);
$nextContest = mysqli_fetch_assoc($nextContestResult);

$isRegisteredForNext = false;
if ($is_logged_in && $nextContest) {
  $checkRegQuery = "SELECT * FROM contest_reg WHERE user_id = ? AND contest_id = ?";
  $stmt = $connection->prepare($checkRegQuery);
  $stmt->bind_param("ii", $_SESSION['user_id'], $nextContest['contest_id']);
  $stmt->execute();
  $isRegisteredForNext = $stmt->get_result()->num_rows > 0;
  $stmt->close();
}

if (isset($_POST['register_next_contest']) && $is_logged_in && $nextContest) {
  $userId = $_SESSION['user_id'];
  $contestId = $nextContest['contest_id'];
  $regQuery = "INSERT IGNORE INTO contest_reg (user_id, contest_id) VALUES (?, ?)";
  $stmt = $connection->prepare($regQuery);
  $stmt->bind_param("ii", $userId, $contestId);
  $stmt->execute();
  $stmt->close();
  $isRegisteredForNext = true;
}
?>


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
    <?php include 'nav.php'; ?>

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

    <div class="flourish-divider">
  <span class="line left"></span>
  <span class="dots">
    <span class="dot mini"></span>
    <span class="dot small"></span>
    <span class="dash"></span>
    <span class="dot large"></span>
    <span class="dash"></span>
    <span class="dot small"></span>
    <span class="dot mini"></span>
  </span>
  <span class="line right"></span>
</div>
    <!-- Countdown for next contest -->
    <section class="countdown">
        <div>
            <div class="header"><i class="fas fa-clock" style="font-size: 1.5rem;"></i> Next Contest </div>
            
            <?php if ($nextContest): ?>
                <div class="subheader"><?php echo htmlspecialchars($nextContest['title']); ?></div>
                <div class="timer" id="countdown" data-contest-time="<?php echo strtotime($nextContest['start_at']) * 1000; ?>">
                    <div class="box">
                        <div class="value" id="days">00</div>
                        <div class="label">Days</div>
                    </div>
                    <div class="box">
                        <div class="value" id="hours">00</div>
                        <div class="label">Hours</div>
                    </div>
                    <div class="box">
                        <div class="value" id="minutes">00</div>
                        <div class="label">Minutes</div>
                    </div>
                    <div class="box">
                        <div class="value" id="seconds">00</div>
                        <div class="label">Seconds</div>
                    </div>
                </div>

                <form method="POST" style="display: inline;">
                    <?php if ($isRegisteredForNext): ?>
                        <button type="button" class="reg-btn registered" disabled>
                            <i class="fas fa-check"></i> Already Registered
                        </button>
                    <?php elseif ($is_logged_in): ?>
                        <button type="submit" name="register_next_contest" class="reg-btn">Register Now</button>
                    <?php else: ?>
                        <button type="button" class="reg-btn" onclick="openModal('login'); return false;">Register Now</button>
                    <?php endif; ?>
                </form>
            <?php else: ?>
                <div class="subheader">No upcoming contests</div>
                <p style="color: #bfd4f3; text-align: center; margin: 2rem 0;">Check back soon for upcoming contests!</p>
            <?php endif; ?>
            
            <form action="contests.php"> <button class="view">View all contests <i class="fas fa-arrow-right"></i></button></form>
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

                        <?php if (mysqli_num_rows($table) > 0): ?>

                            <?php while ($row = mysqli_fetch_assoc($table)): ?>

                                <tr>
                                    <td><?php echo $row['rank']; ?></td>
                                    <td><?php echo htmlspecialchars($row['username']); ?></td>
                                    <td><?php echo htmlspecialchars($row['handle']); ?></td>
                                    <td><?php echo $row['rating']; ?></td>
                                    <td><?php echo $row['solved']; ?></td>
                                </tr>

                            <?php endwhile; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="5">
                                    No users found.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>
                </table>
            </div>

            <form action="lb.php"> <button class="view">View Full Leaderboard <i class="fas fa-arrow-right"></i></button></form>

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

    <!-- <section class="blogs">
        <div>
            <div class="header">Blogs & Resources</div>
            <div>
                nothing yet
            </div>
        </div>
    </section> -->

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
                    <li><a href="#" onclick="openModal('contact'); return false;">Contact</a></li>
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

    <?php include 'modal.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js"></script>
    <script>
        <?php echo file_get_contents('assets/js/script.js'); ?>
    </script>
</body>

</html>