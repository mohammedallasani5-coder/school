<?php include 'includes/header.php'; ?>

<!-- Hero Section -->
<section class="hero">
    <h2><?php echo $lang['hero_title']; ?></h2>
    <p><?php echo $lang['hero_subtitle']; ?></p>
    <a href="login.php" class="cta-button"><?php echo $lang['cta_button']; ?></a>
</section>

<!-- Latest News Section -->
<section class="container" style="margin-top: 50px;">
    <h2 class="section-title"><?php echo $lang['latest_news']; ?></h2>
    <div class="grid-container">
        <?php
        try {
            $stmt = $pdo->query("SELECT * FROM news ORDER BY created_at DESC LIMIT 3");
            $news = $stmt->fetchAll();
            
            if (count($news) > 0) {
                foreach ($news as $item) {
                    echo '<div class="card">';
                    echo '<img src="https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&w=500&q=60" class="card-img" alt="news">';
                    echo '<div class="card-content">';
                    echo '<h3>' . htmlspecialchars($item['title']) . '</h3>';
                    echo '<p>' . htmlspecialchars(substr($item['content'], 0, 100)) . '...</p>';
                    echo '<a href="news.php?id=' . $item['id'] . '" class="read-more">' . $lang['read_more'] . '</a>';
                    echo '</div>';
                    echo '</div>';
                }
            } else {
                echo '<p>' . $lang['no_news'] . '</p>';
            }
        } catch (PDOException $e) {
            echo '<p>Error loading news</p>';
        }
        ?>
    </div>
</section>

<!-- Academic Sections -->
<section class="container" style="margin-top: 50px;">
    <h2 class="section-title"><?php echo $lang['academic_sections']; ?></h2>
    <div class="grid-container">
        <div class="card">
            <img src="https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=500&q=60" class="card-img" alt="elementary">
            <div class="card-content">
                <h3>📚 <?php echo $lang['elementary_stage']; ?></h3>
                <p><?php echo $lang['elementary_desc']; ?></p>
                <a href="subjects.php?level=elementary" class="read-more"><?php echo $lang['view_subjects']; ?></a>
            </div>
        </div>
        <div class="card">
            <img src="https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=500&q=60" class="card-img" alt="middle">
            <div class="card-content">
                <h3>📖 <?php echo $lang['middle_stage']; ?></h3>
                <p><?php echo $lang['middle_desc']; ?></p>
                <a href="subjects.php?level=middle" class="read-more"><?php echo $lang['view_subjects']; ?></a>
            </div>
        </div>
        <div class="card">
            <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=500&q=60" class="card-img" alt="high">
            <div class="card-content">
                <h3>🎓 <?php echo $lang['high_stage']; ?></h3>
                <p><?php echo $lang['high_desc']; ?></p>
                <a href="subjects.php?level=high" class="read-more"><?php echo $lang['view_subjects']; ?></a>
            </div>
        </div>
    </div>
</section>

<!-- Calendar Widget -->
<section class="container" style="margin-top: 50px;">
    <h2 class="section-title"><?php echo $lang['upcoming_events']; ?></h2>
    <div id="calendar-widget"></div>
    
    <div class="grid-container" style="margin-top: 30px;">
        <?php
        try {
            $stmt = $pdo->query("SELECT * FROM events WHERE event_date >= CURDATE() ORDER BY event_date ASC LIMIT 3");
            $events = $stmt->fetchAll();
            
            if (count($events) > 0) {
                foreach ($events as $event) {
                    $eventDate = new DateTime($event['event_date']);
                    echo '<div class="card">';
                    echo '<div class="card-content">';
                    echo '<h3>📅 ' . htmlspecialchars($event['title']) . '</h3>';
                    echo '<p style="color: var(--primary-color); font-weight: bold;">' . $eventDate->format('d/m/Y') . '</p>';
                    echo '<p>' . htmlspecialchars($event['description']) . '</p>';
                    echo '</div>';
                    echo '</div>';
                }
            } else {
                echo '<p style="text-align: center; width: 100%;">' . $lang['no_events'] . '</p>';
            }
        } catch (PDOException $e) {
            echo '<p>Error loading events</p>';
        }
        ?>
    </div>
</section>

<!-- Gallery Preview -->
<section class="container" style="margin-top: 50px; margin-bottom: 50px;">
    <h2 class="section-title"><?php echo $lang['gallery_title']; ?></h2>
    <div class="grid-container">
        <div class="card">
            <!-- صورة رياضة (Pixabay) -->
            <img src="https://cdn.pixabay.com/photo/2016/11/29/02/05/audience-1866738_640.jpg" class="card-img" alt="sports" style="object-fit: cover;">
            <div class="card-content">
                <h3><?php echo $lang['sports_activities']; ?></h3>
                <p><?php echo $lang['sports_desc']; ?></p>
                <a href="gallery.php?category=sports" class="read-more"><?php echo $lang['view_more']; ?></a>
            </div>
        </div>
        <div class="card">
            <!-- صورة ثقافة (Pixabay) -->
            <img src="https://cdn.pixabay.com/photo/2016/02/16/21/07/books-1204029_640.jpg" class="card-img" alt="cultural" style="object-fit: cover;">
            <div class="card-content">
                <h3><?php echo $lang['cultural_activities']; ?></h3>
                <p><?php echo $lang['cultural_desc']; ?></p>
                <a href="gallery.php?category=cultural" class="read-more"><?php echo $lang['view_more']; ?></a>
            </div>
        </div>
        <div class="card">
            <!-- صورة رحلات (Pixabay) -->
            <img src="https://cdn.pixabay.com/photo/2016/01/09/18/27/camera-1130731_640.jpg" class="card-img" alt="trips" style="object-fit: cover;">
            <div class="card-content">
                <h3><?php echo $lang['school_trips']; ?></h3>
                <p><?php echo $lang['trips_desc']; ?></p>
                <a href="gallery.php?category=trips" class="read-more"><?php echo $lang['view_more']; ?></a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
