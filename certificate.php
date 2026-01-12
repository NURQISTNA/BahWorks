<?php 
session_start();
include('db_connect.php'); 
include('header.php'); 

// Dynamic name for the prototype
$display_name = isset($_SESSION['user_name']) ? strtoupper($_SESSION['user_name']) : "KAIDEN";
$display_id = "BAH-9921-00X"; // Mock ID for demo
?>

<div style="background: #f1f5f9; min-height: 100vh; width: 100%; display: flex; flex-direction: column; align-items: center; padding: 40px 0; font-family: 'Plus Jakarta Sans', sans-serif;">
    
    <div style="width: 100%; max-width: 850px; padding: 0 20px;">
        
        <div class="no-print" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; width: 100%;">
            <a href="freelancer_dashboard.php" style="text-decoration: none; font-weight: 700; color: #164A41; font-size: 15px; display: flex; align-items: center; gap: 8px; background: white; padding: 8px 16px; border-radius: 50px; shadow: 0 2px 4px rgba(0,0,0,0.05);">
                <i data-lucide="arrow-left" size="18"></i> Back to Dashboard
            </a>
            
            <button onclick="window.print()" class="btn btn-dark rounded-pill px-4 fw-bold shadow-sm" style="font-size: 13px; background: #000; color: #fff; border: none; padding: 10px 24px; cursor: pointer; display: flex; align-items: center; border-radius: 50px;">
                <i data-lucide="download" size="16" style="margin-right: 8px;"></i> Download PDF
            </button>
        </div>

        <div id="cert-wrap" style="background: white; padding: 60px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1); border-radius: 4px; width: 100%; box-sizing: border-box; text-align: center;">
            
            <div style="border: 12px solid #164A41; padding: 8px;">
                
                <div style="border: 2px solid #164A41; padding: 60px 40px;">
                    
                    <div style="width: 70px; height: 70px; border: 4px double #164A41; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #164A41; margin: 0 auto 30px; background: white;">
                        <i data-lucide="award" size="36"></i>
                    </div>

                    <h1 style="font-weight: 900; color: #164A41; font-size: 48px; margin: 0; letter-spacing: -1px; text-align: center;">BahWorks</h1>
                    <p style="text-transform: uppercase; letter-spacing: 5px; font-size: 11px; font-weight: 800; color: #64748b; margin-top: 10px; margin-bottom: 60px; text-align: center;">Official Certificate of Completion</p>

                    <p style="font-style: italic; color: #64748b; font-size: 18px; margin-bottom: 10px; text-align: center;">This is to certify that</p>
                    
                    <h2 style="font-family: 'Georgia', serif; font-size: 44px; font-weight: bold; color: #0f172a; border-bottom: 2px solid #f1f5f9; display: inline-block; padding: 0 50px 8px; margin-bottom: 40px; text-align: center;">
                        <?php echo $display_name; ?>
                    </h2>
                    
                    <p style="max-width: 500px; margin: 0 auto; line-height: 1.6; color: #475569; font-size: 16px; text-align: center;">
                        has successfully completed the professional micro-internship requirements for the position of
                    </p>
                    
                    <h3 style="color: #164A41; font-weight: 800; font-size: 26px; margin-top: 15px; margin-bottom: 5px; text-align: center;">Social Media Content Creator</h3>
                    <p style="margin-bottom: 60px; font-size: 18px; text-align: center;">at <strong>KK Waterfront Cafe</strong></p>

                    <div style="display: flex; justify-content: space-around; margin-top: 50px;">
                        <div style="width: 180px; text-align: center;">
                            <div style="width: 100%; height: 1px; background: #cbd5e1; margin-bottom: 10px; margin: 0 auto;"></div>
                            <p style="margin: 0; font-weight: 700; font-size: 14px; margin-top: 10px;">Jan 12, 2026</p>
                            <small style="color: #94a3b8; font-size: 12px; text-transform: uppercase;">Date Issued</small>
                        </div>
                        <div style="width: 180px; text-align: center;">
                            <div style="width: 100%; height: 1px; background: #cbd5e1; margin-bottom: 10px; margin: 0 auto;"></div>
                            <p style="margin: 0; font-weight: 700; font-size: 14px; margin-top: 10px;">Platform Manager</p>
                            <small style="color: #94a3b8; font-size: 12px; text-transform: uppercase;">BahWorks Sabah</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="no-print" style="display: flex; justify-content: space-between; align-items: flex-end; margin-top: 40px; padding: 0 15px; width: 100%;">
            <div style="text-align: left;">
                <small style="display: block; font-size: 10px; font-weight: 800; color: #94a3b8; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px;">Verified ID</small>
                <span style="font-weight: 800; font-size: 15px; color: #1e293b;"><?php echo $display_id; ?></span>
            </div>
            
            <div style="text-align: center; opacity: 0.5;">
                <i data-lucide="qr-code" size="32"></i>
                <p style="margin: 3px 0 0; font-size: 9px; font-weight: 800; color: #94a3b8; text-transform: uppercase;">Secure Doc</p>
            </div>

            <div style="text-align: right;">
                <small style="display: block; font-size: 10px; font-weight: 800; color: #94a3b8; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px;">Platform Status</small>
                <span style="color: #166534; font-weight: 800; font-size: 15px;">Verified ✅</span>
            </div>
        </div>

    </div>
</div>

<style>
    /* Printing Logic */
    @media print {
        .no-print, nav, footer { display: none !important; }
        body, html { background: white !important; margin: 0; padding: 0; }
        div[style*="background: #f1f5f9"] { background: white !important; padding: 0 !important; }
        #cert-wrap { box-shadow: none !important; width: 100% !important; padding: 0 !important; margin: 0 !important; border: none !important; }
    }
</style>

<script src="https://unpkg.com/lucide@latest"></script>
<script>lucide.createIcons();</script>