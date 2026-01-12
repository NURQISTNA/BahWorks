<?php 
session_start();
include('header.php'); 

// Dynamic name for the prototype
$freelancer_name = isset($_SESSION['user_name']) ? strtoupper($_SESSION['user_name']) : "KAIDEN";
?>

<div style="background: #f1f5f9; min-height: 100vh; width: 100%; display: flex; flex-direction: column; align-items: center; padding: 60px 0;">
    
    <div style="width: 100%; max-width: 800px; padding: 0 20px;">
        
        <div class="no-print" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <a href="portfolio.php" style="text-decoration: none; font-weight: 700; color: #64748b; font-size: 14px;">
                <i data-lucide="arrow-left" size="18" style="vertical-align: middle; margin-right: 5px;"></i> Back to Portfolio
            </a>
            <button onclick="window.print()" class="btn btn-dark rounded-pill px-4 fw-bold shadow-sm" style="font-size: 14px;">
                <i data-lucide="download" size="16" class="me-2"></i> Download PDF
            </button>
        </div>

        <div id="cert-wrap" style="background: white; padding: 50px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1); border-radius: 4px; width: 100%; box-sizing: border-box;">
            
            <div style="border: 12px solid #164A41; padding: 8px;">
                
                <div style="border: 2px solid #164A41; padding: 60px 30px; text-align: center;">
                    
                    <div style="width: 64px; height: 64px; border: 4px double #164A41; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #164A41; margin: 0 auto 25px;">
                        <i data-lucide="award" size="32"></i>
                    </div>

                    <h1 style="font-weight: 900; color: #164A41; font-size: 42px; margin: 0; line-height: 1;">BahWorks</h1>
                    <p style="text-transform: uppercase; letter-spacing: 4px; font-size: 11px; font-weight: 800; color: #64748b; margin-top: 10px; margin-bottom: 50px;">Official Certificate of Completion</p>

                    <p style="font-style: italic; color: #64748b; font-size: 18px; margin-bottom: 5px;">This is to certify that</p>
                    
                    <h2 style="font-family: 'Georgia', serif; font-size: 42px; font-weight: bold; color: #0f172a; border-bottom: 2px solid #f1f5f9; display: inline-block; padding: 0 40px 5px; margin-bottom: 30px;">
                        <?php echo $freelancer_name; ?>
                    </h2>
                    
                    <p style="max-width: 450px; margin: 0 auto; line-height: 1.5; color: #475569; font-size: 15px;">
                        has successfully completed the professional micro-internship requirements for the position of
                    </p>
                    
                    <h3 style="color: #164A41; font-weight: 800; font-size: 24px; margin-top: 15px; margin-bottom: 5px;">Social Media Content Creator</h3>
                    <p style="margin-bottom: 50px;">at <strong>KK Waterfront Cafe</strong></p>

                    <div style="display: flex; justify-content: space-around; margin-top: 40px;">
                        <div style="width: 150px;">
                            <div style="width: 100%; height: 1px; background: #cbd5e1; margin-bottom: 8px;"></div>
                            <p style="margin: 0; font-weight: 700; font-size: 13px;">Jan 12, 2026</p>
                            <small style="color: #94a3b8; font-size: 11px;">Date Issued</small>
                        </div>
                        <div style="width: 150px;">
                            <div style="width: 100%; height: 1px; background: #cbd5e1; margin-bottom: 8px;"></div>
                            <p style="margin: 0; font-weight: 700; font-size: 13px;">Platform Manager</p>
                            <small style="color: #94a3b8; font-size: 11px;">BahWorks Sabah</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="no-print" style="display: flex; justify-content: space-between; align-items: center; margin-top: 30px; padding: 0 10px;">
            <div style="text-align: left;">
                <small style="display: block; font-size: 10px; font-weight: 800; color: #94a3b8; text-transform: uppercase; letter-spacing: 1px;">Verified ID</small>
                <span style="font-weight: 700; font-size: 14px; color: #1e293b;">BAH-9921-00X</span>
            </div>
            
            <div style="text-align: center; opacity: 0.4;">
                <i data-lucide="qr-code" size="28"></i>
                <p style="margin: 0; font-size: 8px; font-weight: 800; color: #94a3b8;">SECURE DOC</p>
            </div>

            <div style="text-align: right;">
                <small style="display: block; font-size: 10px; font-weight: 800; color: #94a3b8; text-transform: uppercase; letter-spacing: 1px;">Platform Status</small>
                <span style="color: #166534; font-weight: 700; font-size: 14px;">Verified ✅</span>
            </div>
        </div>

        <p class="no-print" style="text-align: center; color: #94a3b8; font-size: 12px; margin-top: 40px;">
            This digital certificate is issued by the BahWorks Platform.
        </p>

    </div>
</div>

<style>
    /* Printing Rules */
    @media print {
        .no-print, nav, footer { display: none !important; }
        body, html { background: white !important; margin: 0; padding: 0; }
        div[style*="background: #f1f5f9"] { background: white !important; padding: 0 !important; }
        #cert-wrap { box-shadow: none !important; width: 100% !important; padding: 0 !important; }
    }
</style>

<script src="https://unpkg.com/lucide@latest"></script>
<script>lucide.createIcons();</script>
<?php include('footer.php'); ?>