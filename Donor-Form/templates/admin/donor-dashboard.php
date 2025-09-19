  <div class="phone-donations-frontend-dashboard" style="padding: 24px;
    background-color: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    font-family: 'Segoe UI', sans-serif;">
      <h1> Dashboard</h1>

      <?php
        $dashboard = new Donors_Dashboard();
        $stats = $dashboard->get_donation_stats();;
        ?>
      <div style="display:flex; justify-content:space-between;">
          <nav style="margin-bottom:20px;" class="phone-donations-nav-tab-wrapper">
              <button class="phone-donations-nav-tab phone-donations-nav-tab-active" data-tab="drop_off_location">
                  Drop-off Locations (<?php echo $stats['drop_off_location']; ?>)</button>
              <button class="phone-donations-nav-tab" data-tab="phone"> Phone Donations
                  (<?php echo $stats['phone']; ?>)</button>
              <button class="phone-donations-nav-tab" data-tab="money"> Money Donations
                  (<?php echo $stats['money']; ?>)</button>
              <button class="phone-donations-nav-tab" data-tab="welcome_kit"> Welcome Kit
                  (<?php echo $stats['welcome_kit']; ?>)</button>
          </nav>

          <div class="phone-donations-actions" style="margin-bottom: 20px;">
              <button id="export-button" style="background-color:#fff; border: solid 1px #6b7280; color:#000;"
                  class=" phone-donations-button phone-donations-button-primary"
                  onclick="phoneDonationsExport('drop_off_location')">
                  <img src="<?php echo plugin_dir_url(__FILE__) . '../../assets/images/download.svg'; ?>" alt="🔻">
                  Export Drop-off Donations
              </button>
          </div>
      </div>





      <div class="phone-donations-tab-content">
          <div class="tab-pane" data-tab="all" style="display:none;">
              <?php $dashboard->render_all_donations_tab(); ?>
          </div>
          <div class="tab-pane" data-tab="drop_off_location">
              <?php $dashboard->render_dropoff_tab(); ?>
          </div>
          <div class="tab-pane" data-tab="phone" style="display:none;">
              <?php $dashboard->render_phone_tab(); ?>
          </div>
          <div class="tab-pane" data-tab="money" style="display:none;">
              <?php $dashboard->render_money_tab(); ?>
          </div>
          <div class="tab-pane" data-tab="welcome_kit" style="display:none;">
              <?php $dashboard->render_welcome_kit_tab(); ?>
          </div>
      </div>
  </div>





  <!-- <div class="phone-donations-stats">
      <div class="phone-donations-stat-box">
          <h3>Total Donations</h3>
          <span class="phone-donations-stat-number"><?php echo $stats['total']; ?></span>
      </div>
      <div class="phone-donations-stat-box">
          <h3>Drop-off Locations</h3>
          <span class="phone-donations-stat-number"><?php echo $stats['drop_off_location']; ?></span>
      </div>
      <div class="phone-donations-stat-box">
          <h3>Phone Donations</h3>
          <span class="phone-donations-stat-number"><?php echo $stats['phone']; ?></span>
      </div>
      <div class="phone-donations-stat-box">
          <h3>Money Donations</h3>
          <span class="phone-donations-stat-number"><?php echo $stats['money']; ?></span>
      </div>
  </div> -->