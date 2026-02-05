<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

// Përfshij db_connect (krijoje nëse nuk ekziston)
require_once 'db_connect.php';
?>
<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AL-Kos Group - Zgjidhjet Profesionale të Arkitekturës</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="stylealb.css">
    <style>
        /* Marketplace Modal */
        .marketplace-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.95);
            z-index: 2000;
            overflow-y: auto;
        }

        .modal-content {
            max-width: 1200px;
            margin: 50px auto;
            background: white;
            border-radius: 15px;
            overflow: hidden;
            position: relative;
            animation: modalFadeIn 0.3s ease;
        }

        @keyframes modalFadeIn {
            from {
                opacity: 0;
                transform: translateY(-50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modal-close {
            position: absolute;
            top: 20px;
            right: 20px;
            background: var(--secondary);
            color: white;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 2001;
            font-size: 1.5rem;
            border: none;
            transition: var(--transition);
        }

        .modal-close:hover {
            background: #c0392b;
            transform: scale(1.1);
        }

        .modal-header {
            padding: 40px;
            background: linear-gradient(135deg, var(--dark), var(--primary));
            color: white;
            position: relative;
        }

        .modal-header h2 {
            color: white;
            font-size: 2.5rem;
            margin-bottom: 10px;
        }

        .modal-category {
            display: inline-block;
            background: var(--secondary);
            padding: 8px 25px;
            border-radius: 25px;
            font-size: 1.1rem;
            margin-top: 10px;
            font-weight: 600;
        }

        .modal-body {
            padding: 40px;
        }

        /* Single Project View */
        .project-details-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            margin-bottom: 50px;
        }

        .project-main-image {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: var(--shadow);
        }

        .project-main-image img {
            width: 100%;
            height: 400px;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .project-main-image img:hover {
            transform: scale(1.02);
        }

        .project-info {
            padding: 20px 0;
        }

        .project-title {
            font-size: 2.2rem;
            color: var(--primary);
            margin-bottom: 20px;
            border-bottom: 3px solid var(--secondary);
            padding-bottom: 15px;
        }

        .project-description {
            font-size: 1.1rem;
            line-height: 1.8;
            color: var(--text-light);
            margin-bottom: 30px;
        }

        .project-specs {
            background: var(--light);
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 30px;
        }

        .spec-item {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #ddd;
        }

        .spec-item:last-child {
            border-bottom: none;
        }

        .spec-label {
            font-weight: 600;
            color: var(--primary);
        }

        .spec-value {
            color: var(--text-light);
            font-weight: 500;
        }

        .project-price {
            font-size: 2rem;
            color: var(--secondary);
            font-weight: 700;
            text-align: right;
            margin-top: 20px;
        }

        /* Project Gallery */
        .project-gallery {
            margin-top: 50px;
            padding-top: 30px;
            border-top: 2px solid var(--light);
        }

        .gallery-title {
            font-size: 1.8rem;
            color: var(--primary);
            margin-bottom: 25px;
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
        }

        .gallery-item {
            border-radius: 10px;
            overflow: hidden;
            cursor: pointer;
            transition: var(--transition);
            height: 150px;
        }

        .gallery-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* All Projects Grid */
        .projects-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 30px;
        }

        .portfolio-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(280px, 1fr));
            gap: 24px;
            align-items: stretch;
        }
        .portfolio-item {
            position: relative;
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: var(--transition);
        }
        .portfolio-item:hover {
            transform: translateY(-6px);
            box-shadow: 0 16px 32px rgba(0,0,0,0.15);
        }
        .portfolio-img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            display: block;
        }
        .portfolio-overlay {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            padding: 16px;
            background: linear-gradient(to top, rgba(0,0,0,0.7), rgba(0,0,0,0));
            color: #fff;
        }

        .project-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: var(--transition);
            border: 1px solid #eee;
        }

        .project-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .project-card-img {
            height: 200px;
            overflow: hidden;
        }

        .project-card-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .project-card:hover .project-card-img img {
            transform: scale(1.1);
        }

        .project-card-info {
            padding: 25px;
        }

        .project-card-info h3 {
            font-size: 1.3rem;
            color: var(--primary);
            margin-bottom: 10px;
        }

        .project-card-info p {
            color: var(--text-light);
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 15px;
        }

        .project-card-details {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 15px;
            border-top: 1px solid #eee;
        }

        .project-card-price {
            color: var(--secondary);
            font-weight: 700;
            font-size: 1.2rem;
        }

        .project-card-size {
            color: var(--text-light);
            font-size: 0.9rem;
        }

        .view-project-btn {
            background: var(--secondary);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            transition: var(--transition);
            width: 100%;
            margin-top: 15px;
            font-size: 1rem;
        }

        .view-project-btn:hover {
            background: #d4a200;
            transform: translateY(-2px);
        }

        /* Butoni "Shiko të gjitha banesat" */
        .view-all-btn {
            background: var(--secondary);
            color: white;
            padding: 10px 25px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 1rem;
            transition: var(--transition);
            margin-top: 10px;
            display: inline-block;
            border: none;
            cursor: pointer;
            font-weight: 600;
        }

        .view-all-btn:hover {
            background: #d4a200;
            transform: translateY(-2px);
        }

        /* Responsive Design for Modal */
        @media (max-width: 992px) {
            .project-details-container {
                grid-template-columns: 1fr;
                gap: 30px;
            }
            
            .project-main-image img {
                height: 300px;
            }
            
            .gallery-grid {
                grid-template-columns: repeat(3, 1fr);
            }
            
            .projects-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .modal-content {
                margin: 20px;
            }
            
            .modal-header {
                padding: 30px 20px;
            }
            
            .modal-body {
                padding: 20px;
            }
            
            .gallery-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .projects-grid {
                grid-template-columns: 1fr;
            }
            
            .modal-header h2 {
                font-size: 2rem;
            }
        }

        @media (max-width: 576px) {
            .gallery-grid {
                grid-template-columns: 1fr;
            }
            
            .project-title {
                font-size: 1.8rem;
            }
            
            .gallery-item {
                height: 120px;
            }
        }
    </style>
</head>
<body>
    <!-- Admin Panel -->
    <div class="admin-panel">
        <?php if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true): ?>
            <a href="admin/dashboard.php" class="admin-btn">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            <a href="admin/logout.php" class="admin-btn logout-btn">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        <?php else: ?>
            <a href="admin/login.php" class="admin-btn">
                <i class="fas fa-user-shield"></i> Admin Login
            </a>
        <?php endif; ?>
    </div>

    <!-- Marketplace Modal -->
    <div id="marketplaceModal" class="marketplace-modal">
        <div class="modal-content">
            <button class="modal-close" onclick="closeMarketplace()">
                <i class="fas fa-times"></i>
            </button>
            
            <div class="modal-header" id="modalHeader">
                <!-- Header content will be filled by JavaScript -->
            </div>
            
            <div class="modal-body" id="modalBody">
                <!-- Body content will be filled by JavaScript -->
            </div>
        </div>
    </div>

    <!-- Language Toggle -->
    <div class="language-toggle">
        <button class="lang-btn active" id="sq-btn">SQ</button>
        <button class="lang-btn" id="en-btn">EN</button>
    </div>
    
    <script>
        document.getElementById("sq-btn").addEventListener("click", function() {
            window.location.href = "indeks.html";
        });
    
        document.getElementById("en-btn").addEventListener("click", function() {
            window.location.href = "indeksang.html";
        });
    </script>

    <!-- Header -->
    <header>
        <div class="header-container">
            <div class="logo">
                <img src="alkos2.png" alt="AL-Kos Group Logo">
                <div class="logo-text">
                    <h1>AL-KOS <span>GROUP</span></h1>
                </div>
            </div>
            
            <button class="mobile-menu-btn">
                <i class="fas fa-bars"></i>
            </button>
            <nav>
                <ul>
                    <li><a href="#home">Kryefaqja</a></li>
                    <li><a href="#about">Rreth Nesh</a></li>
                    <li><a href="#services">Shërbimet</a></li>
                    <li><a href="#portfolio">Portofolio</a></li>
                    <li><a href="#contact">Kontakt</a></li>             
                </ul>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="hero-content">
            <h1>Zgjidhje Inovative të Arkitekturës</h1>
            <p>AL-Kos Group ofron zgjidhje të personalizuara dhe cilësore në fushën e arkitekturës, dizajnit dhe ndërtimit për klientët tanë.</p>
            <a href="#contact" class="btn">Na Kontaktoni</a>
        </div>
    </section>

    <!-- Rreth Nesh -->
    <section class="about" id="about">
        <div class="section-title">
            <h2>Rreth Nesh</h2>
        </div>
        <div class="about-container">
            <div class="about-content">
                <h3>15 Vjet Eksperiencë në Industrinë e Arkitekturës</h3>
                <p>AL-Kos Group është një kompani e specializuar në arkitekturë, dizajn të brendshëm dhe ndërtime me një eksperiencë prej më shumë se 15 vjetësh në treg. Ne kemi realizuar projekte të shumta në shkallë vendi dhe ndërkombëtare.</p>
                <p>Filosofia jonë është të krijojmë hapësira të frytshme, funksionale dhe estetikisht të këndshme që përmbushin nevojat dhe dëshirat e klientëve tanë.</p>
                <div class="about-features">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-medal"></i>
                        </div>
                        <div class="feature-text">
                            <h4>Cilësia e Garantuar</h4>
                            <p>Standarde të larta të cilësisë në çdo projekt</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-lightbulb"></i>
                        </div>
                        <div class="feature-text">
                            <h4>Dizajn Inovativ</h4>
                            <p>Zgjidhje unike dhe kreative për çdo sfidë</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="feature-text">
                            <h4>Ekip Profesional</h4>
                            <p>Ekspertë të kualifikuar me njohuri të thella</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <div class="feature-text">
                            <h4>Në Kohën e Duhur</h4>
                            <p>Përmbushje e afateve pa kompromis në cilësi</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="about-img">
                <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80" alt="Rreth AL-Kos Group">
            </div>
        </div>
    </section>

    <!-- Shërbimet -->
    <section class="services" id="services">
        <div class="section-title">
            <h2>Shërbimet Tona</h2>
        </div>
        <div class="services-container">
            <div class="service-card">
                <div class="service-img">
                    <img src="https://images.unsplash.com/photo-1600607688969-a5bfcd646154?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80" alt="Dizajn Arkitektonik">
                </div>
                <div class="service-content">
                    <h3>Dizajn Arkitektonik</h3>
                    <p>Krijimi i planeve dhe vizatimeve arkitektonike për projekte të ndryshme duke përfshirë banesa, objekte komerciale dhe institucione.</p>
                    <a href="#contact" class="read-more">Mëso më shumë <i class="fas fa-arrow-right"></i></a>

                </div>
            </div>
            <div class="service-card">
                <div class="service-img">
                    <img src="https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1400&q=80" alt="Dizajn i Brendshëm">
                </div>
                <div class="service-content">
                    <h3>Dizajn i Brendshëm</h3>
                    <p>Planifikimi dhe dizajnimi i hapësirave të brendshme për të krijuar ambiente komode, funksionale dhe estetikisht të këndshme.</p>
                    <a href="#contact" class="read-more">Mëso më shumë <i class="fas fa-arrow-right"></i></a>

                </div>
            </div>
            <div class="service-card">
                <div class="service-img">
                    <img src="https://images.unsplash.com/photo-1605276374104-dee2a0ed3cd6?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80" alt="Menaxhimi i Projekteve">
                </div>
                <div class="service-content">
                    <h3>Menaxhimi i Projekteve</h3>
                    <p>Menaxhimi i plotë i projekteve të ndërtimit nga koncepti deri në përfundimin përfundimtar duke siguruar cilësinë dhe afatet.</p>
                    <a href="#contact" class="read-more">Mëso më shumë <i class="fas fa-arrow-right"></i></a>

                </div>
            </div>
        </div>
    </section>

    <!-- Portofolio -->
    <section class="portfolio" id="portfolio">
        <div class="section-title">
            <h2>Portofolio Jonë</h2>
        </div>
        <div class="portfolio-container">
            <div class="portfolio-filter">
                <button class="filter-btn active" data-filter="all">Të Gjitha</button>
                <button class="filter-btn" data-filter="residential">Banesa</button>
                <button class="filter-btn" data-filter="commercial">Komerciale</button>
                <button class="filter-btn" data-filter="interior">Dizajn i Brendshëm</button>
            </div>
            <div class="portfolio-grid">
                <?php
                $projects_rs = getLatestProjects($conn, 3);
                if ($projects_rs && mysqli_num_rows($projects_rs) > 0):
                    while ($p = mysqli_fetch_assoc($projects_rs)):
                        $category = $p['kategoria'] ?: 'other';
                        $img = (!empty($p['image']) && file_exists('uploads/' . $p['image'])) ?
                               'uploads/' . $p['image'] :
                               'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1470&q=80';
                        $title = htmlspecialchars($p['title']);
                        $desc = htmlspecialchars($p['description']);
                        $project_id = $p['id'];
                ?>
                <div class="portfolio-item" data-category="<?php echo $category; ?>">
                    <img src="<?php echo $img; ?>" alt="<?php echo $title; ?>" class="portfolio-img">
                    <div class="portfolio-overlay">
                        <h3><?php echo $title; ?></h3>
                        <p><?php echo mb_strimwidth($desc, 0, 80, '...'); ?></p>
                        <?php if ($category == 'residential'): ?>
                            <button class="view-all-btn" onclick="openResidentialMarketplace()">
                                <i class="fas fa-building"></i> Shiko të gjitha banesat
                            </button>
                        <?php else: ?>
                            <button class="view-all-btn" onclick="openProjectDetails(<?php echo $project_id; ?>)">
                                <i class="fas fa-search"></i> Shiko Detajet
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
                <?php
                    endwhile;
                else:
                ?>
                <div style="text-align:center;padding:40px;width:100%;grid-column:1/-1;">
                    <i class="fas fa-project-diagram fa-3x" style="color:#ddd;margin-bottom:20px;"></i>
                    <h3>Nuk ka projekte të regjistruara</h3>
                    <p>Shtoni projekte nga paneli i administratorit për t'i parë këtu.</p>
                    <?php if (isset($_SESSION['admin_logged_in'])): ?>
                    <a href="admin/add_projekt.php" class="btn" style="margin-top:15px;">
                        <i class="fas fa-plus"></i> Shto Projekt të Ri
                    </a>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
   
   
    <!-- Testimoniale -->
    <section class="testimonials">
        <div class="section-title">
            <h2>Çfarë Thonë Klientët Tanë</h2>
        </div>
        <div class="testimonials-container">
            <div class="testimonial-slider">
                <div class="testimonial-slide">
                    <div class="client-img">
                        <img src="https://randomuser.me/api/portraits/men/75.jpg" alt="Klient 1">
                    </div>
                    <div class="client-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="client-text">"AL-Kos Group transformoi vizionin tim në realitet. Vila jonë e re është pikërisht ajo që kishim imagjinuar dhe edhe më shumë. Professionalizmi dhe përkushtimi i tyre ishin të jashtëzakonshëm."</p>
                    <div class="client-info">
                        <h4>Agron Berisha</h4>
                        <p>Klient, Projekt Banimi</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Kontakt -->
    <section class="contact" id="contact">
        <div class="section-title">
            <h2>Na Kontaktoni</h2>
        </div>
        <div class="contact-container">
            <div class="contact-info">
                <div class="contact-item">
                    <div class="contact-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div class="contact-text">
                        <h3>Adresa</h3>
                        <p>Rr. "Muharrem Fejza",Pristine, Kosova</p>
                    </div>
                </div>
                <div class="contact-item">
                    <div class="contact-icon">
                        <i class="fas fa-phone-alt"></i>
                    </div>
                    <div class="contact-text">
                        <h3>Telefoni</h3>
                        <a href="tel:+355123456789">+383 43 506 279</a>
                    </div>
                </div>
                <div class="contact-item">
                    <div class="contact-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="contact-text">
                        <h3>Email</h3>
                        <a href="mailto:info@alkosgroup.com">info@alkosgroup.com</a>
                    </div>
                </div>
                <div class="contact-item">
                    <div class="contact-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="contact-text">
                        <h3>Orari i Punës</h3>
                        <p>E Hënë - E Premte: 08:00 - 17:00</p>
                        <p>E Shtunë: 09:00 - 13:00</p>
                    </div>
                </div>
            </div>
            <div class="contact-form">
                <form action="process_contact.php" method="POST">
                    <div class="form-group">
                        <label for="name">Emri i Plotë</label>
                        <input type="text" id="name" name="name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="phone">Telefoni</label>
                        <input type="tel" id="phone" name="phone" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="subject">Subjekti</label>
                        <input type="text" id="subject" name="subject" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="message">Mesazhi</label>
                        <textarea id="message" name="message" class="form-control" required></textarea>
                    </div>
                    <button type="submit" class="btn">Dërgo Mesazhin</button>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-container">
            <div class="footer-col">
                <div class="logo">
                    <img src="alkos2.png" alt="AL-Kos Group Logo">
                    <div class="logo-text">
                        <h1>AL-KOS <span>GROUP</span></h1> 
                    </div>
                </div>
                <p>AL-Kos Group është një kompani e specializuar në arkitekturë, dizajn të brendshëm dhe ndërtime me një eksperiencë prej më shumë se 15 vjetësh në treg.</p>
                <div class="footer-social">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
            <div class="footer-col">
                <h3>Shërbimet</h3>
                <ul class="footer-links">
                    <li><a href="#services">Dizajn Arkitektonik</a></li>
                    <li><a href="#services">Dizajn i Brendshëm</a></li>
                    <li><a href="#services">Menaxhimi i Projekteve</a></li>
                    <li><a href="#services">Konsulencë Ndërtimi</a></li>
                    <li><a href="#services">Ristrukturim dhe Renovim</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h3>Lidhje të Shpejta</h3>
                <ul class="footer-links">
                    <li><a href="#home">Kryefaqja</a></li>
                    <li><a href="#about">Rreth Nesh</a></li>
                    <li><a href="#services">Shërbimet</a></li>
                    <li><a href="#portfolio">Portofolio</a></li>
                    <li><a href="#contact">Kontakt</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h3>Lajme dhe Blog</h3>
                <p>Regjistrohu për lajmet dhe ofertat tona të fundit.</p>
                <form action="process_newsletter.php" method="POST" class="newsletter-form">
                    <input type="email" name="email" placeholder="Emaili juaj" class="form-control" required>
                    <button type="submit" class="btn">Regjistrohu</button>
                </form>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2023 AL-Kos Group. Të gjitha të drejtat e rezervuara.</p>
        </div>
    </footer>

    <script>
        // Marketplace Data for Residential
        const residentialProjects = {
            title: "Banesat Tona",
            category: "Banesa",
            description: "Eksploroni koleksionin tonë të banesave të dizajnuara me pasion dhe profesionalizëm. Çdo projekt është unik dhe i përshtatur nevojave specifike të klientëve tanë. Zgjidhni banesën që përshtatet më mirë me stilin tuaj të jetesës.",
            projects: [
                {
                    id: 1,
                    title: "Banesa Moderne 3+1",
                    mainImage: "https://images.unsplash.com/photo-1600607688969-a5bfcd646154?ixlib=rb-4.0.3&auto=format&fit=crop&w=1470&q=80",
                    description: "Banesë moderne me 3 dhoma gjumi, 1 banjo, kuzhinë të hapur dhe ballkon të gjerë. Ideal për familje. Dizajnuar me materiale cilësore dhe teknologji të avancuar për rehati maksimale.",
                    price: "€120,000",
                    size: "120 m²",
                    rooms: "3+1",
                    location: "Prishtinë",
                    year: "2023",
                    status: "Gati për banim",
                    gallery: [
                        "https://images.unsplash.com/photo-1600607688969-a5bfcd646154?ixlib=rb-4.0.3&auto=format&fit=crop&w=1470&q=80",
                        "https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?ixlib=rb-4.0.3&auto=format&fit=crop&w=1453&q=80",
                        "https://images.unsplash.com/photo-1600566752355-35792bedcfea?ixlib=rb-4.0.3&auto=format&fit=crop&w=1470&q=80",
                        "https://images.unsplash.com/photo-1600573472592-401b489a3cdc?ixlib=rb-4.0.3&auto=format&fit=crop&w=1470&q=80",
                        "https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?ixlib=rb-4.0.3&auto=format&fit=crop&w=1470&q=80"
                    ]
                },
                {
                    id: 2,
                    title: "Vilë Luksoze me Pamje",
                    mainImage: "https://images.unsplash.com/photo-1600566752355-35792bedcfea?ixlib=rb-4.0.3&auto=format&fit=crop&w=1470&q=80",
                    description: "Vilë dykatëshe luksoze me pishinë private, kopsht të madh dhe pamje panoramike. Komplet e mobiluar me mobilje italiane dhe pajisje të avancuara shtëpiake.",
                    price: "€350,000",
                    size: "280 m²",
                    rooms: "5+3",
                    location: "Pejë",
                    year: "2022",
                    status: "Gati për banim",
                    gallery: [
                        "https://images.unsplash.com/photo-1600566752355-35792bedcfea?ixlib=rb-4.0.3&auto=format&fit=crop&w=1470&q=80",
                        "https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?ixlib=rb-4.0.3&auto=format&fit=crop&w=1453&q=80",
                        "https://images.unsplash.com/photo-1600607688969-a5bfcd646154?ixlib=rb-4.0.3&auto=format&fit=crop&w=1470&q=80",
                        "https://images.unsplash.com/photo-1600573472592-401b489a3cdc?ixlib=rb-4.0.3&auto=format&fit=crop&w=1470&q=80",
                        "https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?ixlib=rb-4.0.3&auto=format&fit=crop&w=1470&q=80"
                    ]
                },
                {
                    id: 3,
                    title: "Apartament Penthouse",
                    mainImage: "https://images.unsplash.com/photo-1512917774080-9991f1c4c750?ixlib=rb-4.0.3&auto=format&fit=crop&w=1470&q=80",
                    description: "Apartament luksoz në katin e fundit me terracë private dhe pamje të plotë të qytetit. Standard premium me sistem të automatizuar shtëpie dhe siguri maksimale.",
                    price: "€250,000",
                    size: "150 m²",
                    rooms: "3+2",
                    location: "Prishtinë",
                    year: "2023",
                    status: "Në ndërtim",
                    gallery: [
                        "https://images.unsplash.com/photo-1512917774080-9991f1c4c750?ixlib=rb-4.0.3&auto=format&fit=crop&w=1470&q=80",
                        "https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?ixlib=rb-4.0.3&auto=format&fit=crop&w=1453&q=80",
                        "https://images.unsplash.com/photo-1600607688969-a5bfcd646154?ixlib=rb-4.0.3&auto=format&fit=crop&w=1470&q=80",
                        "https://images.unsplash.com/photo-1600573472592-401b489a3cdc?ixlib=rb-4.0.3&auto=format&fit=crop&w=1470&q=80",
                        "https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?ixlib=rb-4.0.3&auto=format&fit=crop&w=1470&q=80"
                    ]
                },
                {
                    id: 4,
                    title: "Banesë Familjare",
                    mainImage: "https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?ixlib=rb-4.0.3&auto=format&fit=crop&w=1453&q=80",
                    description: "Banesë e përshtatur për familje me fëmijë, me hapësira të gjera dhe oborr të sigurt për fëmijët. Dhomë lojërash dhe hapësirë pune të integruar.",
                    price: "€180,000",
                    size: "160 m²",
                    rooms: "4+2",
                    location: "Gjilan",
                    year: "2023",
                    status: "Gati për banim",
                    gallery: [
                        "https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?ixlib=rb-4.0.3&auto=format&fit=crop&w=1453&q=80",
                        "https://images.unsplash.com/photo-1600607688969-a5bfcd646154?ixlib=rb-4.0.3&auto=format&fit=crop&w=1470&q=80",
                        "https://images.unsplash.com/photo-1600566752355-35792bedcfea?ixlib=rb-4.0.3&auto=format&fit=crop&w=1470&q=80",
                        "https://images.unsplash.com/photo-1600573472592-401b489a3cdc?ixlib=rb-4.0.3&auto=format&fit=crop&w=1470&q=80",
                        "https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?ixlib=rb-4.0.3&auto=format&fit=crop&w=1470&q=80"
                    ]
                }
            ]
        };

        // Open Residential Marketplace (All Projects)
        function openResidentialMarketplace() {
            const modal = document.getElementById('marketplaceModal');
            const modalHeader = document.getElementById('modalHeader');
            const modalBody = document.getElementById('modalBody');
            
            // Update header
            modalHeader.innerHTML = `
                <h2>${residentialProjects.title}</h2>
                <div class="modal-category">${residentialProjects.category}</div>
            `;
            
            // Update body with all projects
            modalBody.innerHTML = `
                <p class="category-description">${residentialProjects.description}</p>
                <div class="projects-grid">
                    ${residentialProjects.projects.map(project => `
                        <div class="project-card">
                            <div class="project-card-img">
                                <img src="${project.mainImage}" alt="${project.title}">
                            </div>
                            <div class="project-card-info">
                                <h3>${project.title}</h3>
                                <p>${project.description.substring(0, 100)}...</p>
                                <div class="project-card-details">
                                    <span class="project-card-price">${project.price}</span>
                                    <span class="project-card-size">${project.size} | ${project.rooms}</span>
                                </div>
                                <button class="view-project-btn" onclick="openSingleProject(${project.id})">
                                    <i class="fas fa-eye"></i> Shiko Detajet
                                </button>
                            </div>
                        </div>
                    `).join('')}
                </div>
            `;
            
            // Show modal
            modal.style.display = 'block';
            document.body.style.overflow = 'hidden';
        }

        // Open Single Project View
        function openSingleProject(projectId) {
            const project = residentialProjects.projects.find(p => p.id === projectId);
            if (!project) return;
            
            const modal = document.getElementById('marketplaceModal');
            const modalHeader = document.getElementById('modalHeader');
            const modalBody = document.getElementById('modalBody');
            
            // Update header
            modalHeader.innerHTML = `
                <h2>${project.title}</h2>
                <div class="modal-category">Banesa</div>
            `;
            
            // Update body with single project details
            modalBody.innerHTML = `
                <button class="view-all-btn" onclick="openResidentialMarketplace()" style="margin-bottom: 20px;">
                    <i class="fas fa-arrow-left"></i> Kthehu te të gjitha banesat
                </button>
                
                <div class="project-details-container">
                    <div class="project-main-image">
                        <img src="${project.mainImage}" alt="${project.title}" id="mainProjectImage">
                    </div>
                    
                    <div class="project-info">
                        <h2 class="project-title">${project.title}</h2>
                        <p class="project-description">${project.description}</p>
                        
                        <div class="project-specs">
                            <div class="spec-item">
                                <span class="spec-label">Çmimi:</span>
                                <span class="spec-value">${project.price}</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Madhësia:</span>
                                <span class="spec-value">${project.size}</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Dhomat:</span>
                                <span class="spec-value">${project.rooms}</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Lokacioni:</span>
                                <span class="spec-value">${project.location}</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Viti:</span>
                                <span class="spec-value">${project.year}</span>
                            </div>
                            <div class="spec-item">
                                <span class="spec-label">Statusi:</span>
                                <span class="spec-value">${project.status}</span>
                            </div>
                        </div>
                        
                        <div class="project-price">${project.price}</div>
                    </div>
                </div>
                
                <div class="project-gallery">
                    <h3 class="gallery-title">Gallery</h3>
                    <div class="gallery-grid">
                        ${project.gallery.map((img, index) => `
                            <div class="gallery-item" onclick="changeMainImage('${img}')">
                                <img src="${img}" alt="Foto ${index + 1}">
                            </div>
                        `).join('')}
                    </div>
                </div>
                
                <button class="view-project-btn" onclick="openResidentialMarketplace()" style="margin-top: 30px; width: auto; padding: 15px 30px;">
                    <i class="fas fa-arrow-left"></i> Kthehu te të gjitha banesat
                </button>
            `;
            
            // Show modal
            modal.style.display = 'block';
            document.body.style.overflow = 'hidden';
        }

        // Change main image when clicking on gallery thumbnails
        function changeMainImage(imageUrl) {
            const mainImage = document.getElementById('mainProjectImage');
            if (mainImage) {
                mainImage.src = imageUrl;
            }
        }

        // Close Marketplace
        function closeMarketplace() {
            const modal = document.getElementById('marketplaceModal');
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        // Mobile Menu Toggle
        const mobileMenuBtn = document.querySelector('.mobile-menu-btn');
        const nav = document.querySelector('nav');

        mobileMenuBtn.addEventListener('click', () => {
            nav.classList.toggle('active');
            mobileMenuBtn.innerHTML = nav.classList.contains('active') ? 
                '<i class="fas fa-times"></i>' : '<i class="fas fa-bars"></i>';
        });

        // Close mobile menu when clicking on a link
        document.querySelectorAll('nav ul li a').forEach(link => {
            link.addEventListener('click', () => {
                nav.classList.remove('active');
                mobileMenuBtn.innerHTML = '<i class="fas fa-bars"></i>';
            });
        });

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Header scroll effect
        window.addEventListener('scroll', () => {
            if (window.scrollY > 100) {
                document.querySelector('header').style.background = 'rgba(255, 255, 255, 0.95)';
                document.querySelector('header').style.boxShadow = '0 5px 15px rgba(0, 0, 0, 0.1)';
            } else {
                document.querySelector('header').style.background = 'white';
                document.querySelector('header').style.boxShadow = '0 5px 15px rgba(0, 0, 0, 0.1)';
            }
        });

        // Portfolio filter
        const filterBtns = document.querySelectorAll('.filter-btn');
        const portfolioItems = document.querySelectorAll('.portfolio-item');

        filterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                // Remove active class from all buttons
                filterBtns.forEach(btn => btn.classList.remove('active'));
                // Add active class to clicked button
                btn.classList.add('active');
                
                const filter = btn.getAttribute('data-filter');
                
                portfolioItems.forEach(item => {
                    if (filter === 'all' || item.getAttribute('data-category') === filter) {
                        item.style.display = 'block';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        });

        // Close modal on ESC key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeMarketplace();
            }
        });

        // Close modal on outside click
        document.getElementById('marketplaceModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeMarketplace();
            }
        });

        // Add hover effect to portfolio items
        document.querySelectorAll('.portfolio-item').forEach(item => {
            item.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-10px)';
                this.style.boxShadow = '0 15px 30px rgba(0, 0, 0, 0.2)';
            });
            
            item.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
                this.style.boxShadow = 'none';
            });
        });
    </script>


    <!-- Project Details Modal -->
<div id="projectModal" class="marketplace-modal">
  <div class="modal-content">
    <button class="modal-close" onclick="closeProjectModal()">&times;</button>

    <div class="modal-header">
      <h2 id="modalTitle">Projekt</h2>
      <span id="modalCategory" class="modal-category"></span>
    </div>

    <div class="modal-body">
      <div class="project-details-container">
        <div class="project-main-image">
          <img id="modalMainImage" src="" alt="Project Image">
        </div>

        <div class="project-info">
          <h3 class="project-title" id="modalProjectTitle"></h3>
          <p class="project-description" id="modalDescription"></p>

          <div class="project-specs">
            <div class="spec-item"><span class="spec-label">Lokacioni</span><span class="spec-value" id="modalLocation">-</span></div>
            <div class="spec-item"><span class="spec-label">Sipërfaqja</span><span class="spec-value" id="modalArea">-</span></div>
            <div class="spec-item"><span class="spec-label">Viti</span><span class="spec-value" id="modalYear">-</span></div>
            <div class="spec-item"><span class="spec-label">Statusi</span><span class="spec-value" id="modalStatus">-</span></div>
          </div>
        </div>
      </div>

      <div class="project-gallery">
        <h3 class="gallery-title">Foto tjera</h3>
        <div id="modalGallery" class="gallery-grid"></div>
      </div>
    </div>
  </div>
</div>
<script>
async function openProjectDetails(projectId) {
  try {
    const res = await fetch('get_project.php?id=' + projectId);
    const data = await res.json();

    if (!data || !data.ok) {
      alert(data?.error || 'Projekti nuk u gjet.');
      return;
    }

    const p = data.project;

    document.getElementById('modalTitle').textContent = p.title || 'Projekt';
    document.getElementById('modalProjectTitle').textContent = p.title || '';
    document.getElementById('modalCategory').textContent = p.category || '';
    document.getElementById('modalDescription').textContent = p.description || '';

    document.getElementById('modalLocation').textContent = p.location || '-';
    document.getElementById('modalArea').textContent = p.area ? (p.area + ' m²') : '-';
    document.getElementById('modalYear').textContent = p.year || '-';
    document.getElementById('modalStatus').textContent = p.status || '-';

    // Foto kryesore
    const mainImg = p.mainImage || '';
    document.getElementById('modalMainImage').src = mainImg;

    // Galeria
    const gallery = document.getElementById('modalGallery');
    gallery.innerHTML = '';

    if (Array.isArray(p.images) && p.images.length > 0) {
      p.images.forEach(obj => {
        const path = obj.image_path || '';
        if (!path) return;

        const img = document.createElement('img');
        img.src = path.startsWith('uploads/') ? path : ('uploads/' + path);
        img.style.width = '100%';
        img.style.height = '150px';
        img.style.objectFit = 'cover';
        img.style.borderRadius = '10px';
        gallery.appendChild(img);
      });
    }

    document.getElementById('projectModal').style.display = 'block';
    document.body.style.overflow = 'hidden';

  } catch (e) {
    console.error(e);
    alert('Gabim gjatë hapjes së projektit.');
  }
}

function closeProjectModal() {
  document.getElementById('projectModal').style.display = 'none';
  document.body.style.overflow = 'auto';
}

document.addEventListener('click', function(e) {
  const modal = document.getElementById('projectModal');
  if (modal && e.target === modal) closeProjectModal();
});
</script>


</body>
</html>
<?php
// Mbyll lidhjen me databazën
if (isset($conn) && $conn) {
    mysqli_close($conn);
}
?>
