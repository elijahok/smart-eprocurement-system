    </main>

    <!-- Footer -->
    <footer class="bg-dark text-light py-4 mt-5" role="contentinfo">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5><?php echo APP_NAME; ?></h5>
                    <p>Streamlining procurement processes with intelligent vendor scoring.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p>&copy; <?php echo date('Y'); ?> All rights reserved.</p>
                    <p>Version <?php echo APP_VERSION; ?></p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS (optional - for enhanced interactivity) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <?php if (isset($additionalJS)): ?>
        <?php foreach ($additionalJS as $js): ?>
            <script src="<?php echo $js; ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>
