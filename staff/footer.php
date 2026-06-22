</main>

<footer class="court-footer">
    <div class="footer-inner">
        © <?php echo date("Y"); ?> Kenya Judicial Filing System |
        Admin: Brian Mochama | 📞 0741934436
    </div>
</footer>

<style>
/* ===== Maroon-Themed Footer ===== */
.court-footer {
    background: maroon;               /* solid maroon background */
    color: white;                     /* white text */
    text-align: center;
    padding: 12px 0;
    font-weight: bold;
    box-shadow: 0 -3px 8px rgba(0,0,0,0.2);
    position: fixed;                  /* always at bottom */
    width: 100%;
    bottom: 0;
    left: 0;
    z-index: 999;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.court-footer .footer-inner {
    max-width: 1200px;
    margin: 0 auto;
}
</style>

</body>
</html>
