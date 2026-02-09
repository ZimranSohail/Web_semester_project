<style>
    
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
        }
        
        .hero {
            position: relative;
            overflow: hidden;
        }
        
        .dark-background {
            background-color: #1a1a1a;
        }
        
        .video-container {
            position: relative;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            transition: transform 0.3s ease;
        }
        
        .video-container:hover {
            transform: scale(1.02);
        }
        
        .video-thumbnail {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    position: absolute; /* added */
    top: 0;
    left: 0;
    z-index: 1; /* behind the play button */
}

.play-button {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 80px;
    height: 80px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.9);
    display: flex;
    justify-content: center;
    align-items: center;
    text-decoration: none;
    transition: all 0.3s ease;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    z-index: 2; /* on top of the image */
}

        
        .play-button:hover {
            background: white;
            transform: translate(-50%, -50%) scale(1.1);
        }
        
        .play-icon {
            display: block;
            width: 0;
            height: 0;
            border-left: 25px solid var(--primary-red);
            border-top: 15px solid transparent;
            border-bottom: 15px solid transparent;
            margin-left: 5px;
        }
        
        .cta-btn {
            padding: 12px 25px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .cta-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 7px 15px rgba(0, 0, 0, 0.2);
        }
    </style>
    <section id="hero" class="hero section dark-background" style="position:relative;">

        <!-- Background Image -->
        <img src="assets/img/hero-bg.jpg" alt="" style="width:100%; height:100%; object-fit:cover; position:absolute; top:0; left:0; z-index:1;">

        <div class="container d-flex flex-column align-items-center text-center" style="position:relative; z-index:2; padding:100px 0; color:#ff4d4d;">

            <!-- Hero Title and Text -->
            <h2 data-aos="fade-up" data-aos-delay="100" style="color: white;">
                Welcome to <span style="color:#ff1a1a;">DineAura</span>
            </h2>
            <p data-aos="fade-up" data-aos-delay="200" style="color: white;">
                Delivering great food for more than 18 years!
            </p>

            <!-- Hero Buttons -->
            <div class="d-flex mt-4 flex-column flex-sm-row gap-3" data-aos="fade-up" data-aos-delay="300">
                <a href="#menu" class="cta-btn">Our Menu</a>
                <a href="#book-a-table" class="cta-btn">Book a Table</a>
            </div>

            <!-- Video Section with YouTube Thumbnail -->
            <div class="video-container mt-5" data-aos="fade-up" data-aos-delay="400" style="width:100%; max-width:600px; height:340px;">
                
                <!-- YouTube Thumbnail -->
                <img src="https://img.youtube.com/vi/Y7f98aduVJ8/maxresdefault.jpg" alt="Restaurant Video" class="video-thumbnail">
                
                <!-- Play Button -->
                <a href="https://www.youtube.com/watch?v=Y7f98aduVJ8" class="glightbox play-button">
                    <span class="play-icon"></span>
                </a>
                
            </div>

        </div>

    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>