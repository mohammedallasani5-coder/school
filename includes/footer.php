    </main>
    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3><?php echo $lang['school_name']; ?></h3>
                <p><?php echo $lang['hero_subtitle']; ?></p>
            </div>
            <div class="footer-section">
                <h3><?php echo $lang['quick_links']; ?></h3>
                <ul class="footer-links">
                    <li><a href="<?php echo $base_url; ?>index.php"><?php echo $lang['home']; ?></a></li>
                    <li><a href="<?php echo $base_url; ?>news.php"><?php echo $lang['news']; ?></a></li>
                    <li><a href="<?php echo $base_url; ?>login.php"><?php echo $lang['student_portal']; ?></a></li>
                    <li><a href="<?php echo $base_url; ?>login.php"><?php echo $lang['teacher_portal']; ?></a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3><?php echo $lang['contact_title']; ?></h3>
                <ul class="footer-links">
                    <li><?php echo $lang['address']; ?></li>
                    <li><?php echo $lang['phone']; ?></li>
                    <li><?php echo $lang['email_label']; ?></li>
                </ul>
            </div>
        </div>
        <div class="copyright">
            <p><?php echo $lang['footer_text']; ?> &copy; <?php echo date('Y'); ?> <?php echo $lang['school_name']; ?></p>
        </div>
    </footer>
    <script src="<?php echo $base_url; ?>assets/js/main.js"></script>
</body>
</html>
