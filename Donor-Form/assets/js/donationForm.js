class DonationFormManager {
  constructor() {
    this.formData = {};
    this.populationAttempted = false;
    this.isSubmitting = false;
    this.shippingLabelData = null; // Store label data for download

    this.init();
  }

  init() {
    this.bindEvents();
    this.initializeAmountSelection();
    this.initializeDeviceManagement();
    this.initializeShipEngineIntegration();
    this.setupAutoPopulation();
  }

  showStep(stepId) {
    document.getElementById(stepId)?.classList.add("active");
  }

  // =================
  // AMOUNT SELECTION
  // =================

  initializeAmountSelection() {
    const amountBtns = document.querySelectorAll(".amount-btn");
    const customAmountInput = document.getElementById("custom_amount");
    const selectedAmountInput = document.getElementById("selected_amount");

    amountBtns.forEach((btn) => {
      btn.addEventListener("click", (e) =>
        this.handleAmountSelection(e, customAmountInput, selectedAmountInput)
      );
    });

    customAmountInput?.addEventListener("input", () => {
      selectedAmountInput.value = customAmountInput.value;
      this.updateCoverFees(selectedAmountInput, customAmountInput);
    });
  }

  handleAmountSelection(event, customAmountInput, selectedAmountInput) {
    // Remove selected class from all buttons
    document
      .querySelectorAll(".amount-btn")
      .forEach((btn) => btn.classList.remove("selected"));

    // Add selected class to clicked button
    event.target.classList.add("selected");

    const amount = event.target.dataset.amount;

    if (amount === "other") {
      customAmountInput.style.display = "block";
      selectedAmountInput.value = "";
      customAmountInput.focus();
    } else {
      customAmountInput.style.display = "none";
      selectedAmountInput.value = amount;
    }

    this.updateCoverFees(selectedAmountInput, customAmountInput);
  }

  updateCoverFees(selectedAmountInput, customAmountInput) {
    const amount = parseFloat(
      selectedAmountInput.value || customAmountInput.value || 0
    );
    const coverFeesLabel = document.querySelector('label[for="cover_fees"]');

    if (coverFeesLabel) {
      if (amount > 0) {
        const fees = (amount * 0.0202 + 0.51).toFixed(2);
        coverFeesLabel.textContent = `Add ${fees} USD to help cover the fees.`;
      } else {
        coverFeesLabel.textContent = "Add $0.00 USD to help cover the fees.";
      }
    }
  }

  // =================
  // DEVICE MANAGEMENT
  // =================

  initializeDeviceManagement() {
    const deviceQuantity = document.getElementById("device_quantity");
    const addRowBtn = document.getElementById("addRowBtn");

    if (deviceQuantity) {
      deviceQuantity.addEventListener("input", () =>
        this.handleDeviceQuantityChange()
      );
      this.handleDeviceQuantityChange(); // Initial check
    }

    if (addRowBtn) {
      addRowBtn.addEventListener("click", () => this.addDeviceRow());
    }
  }

  handleDeviceQuantityChange() {
    const deviceQuantity = document.getElementById("device_quantity");
    const quantity = parseInt(deviceQuantity.value, 10) || 0;

    this.toggleShippingMessage(quantity);
    this.toggleDeviceTable(quantity);
    this.toggleShipEngineForms(quantity);
  }

  toggleShippingMessage(quantity) {
    const shippingMessage = document.getElementById("ShipstationMessage");
    const createOrderContent = document.querySelector("#createOrderContent");

    if (shippingMessage && createOrderContent) {
      if (quantity > 10) {
        shippingMessage.style.display = "block";
        createOrderContent.style.display = "block";
      } else {
        shippingMessage.style.display = "none";
        createOrderContent.style.display = "none";
      }
    }
  }

  toggleDeviceTable(quantity) {
    const table = document.getElementById("deviceTable");
    const deviceDetailsHeader = document.getElementById("deviceDetailsHeader");
    const addRowBtn = document.getElementById("addRowBtn");
    const tbody = table?.querySelector("tbody");

    if (!table || !deviceDetailsHeader || !addRowBtn || !tbody) return;

    if (quantity > 0) {
      deviceDetailsHeader.style.display = "block";
      table.style.display = "table";
      addRowBtn.style.display = "inline-block";

      // Ensure at least one row exists
      if (tbody.children.length === 0) {
        this.createDeviceRow(tbody);
      }

      this.adjustDeviceRowQuantities(tbody, quantity);
    } else {
      deviceDetailsHeader.style.display = "none";
      table.style.display = "none";
      addRowBtn.style.display = "none";
      tbody.innerHTML = "";
    }
  }

  toggleShipEngineForms(quantity) {
    const createOrderContent = document.querySelector("#createOrderContent");
    const template = document.querySelector("#shipengineFormsTemplate");

    if (!createOrderContent || !template) return;

    if (quantity > 10) {
      if (!createOrderContent.hasChildNodes()) {
        createOrderContent.innerHTML = template.innerHTML;

        // Initialize radio button listeners after form insertion
        this.initializeRadioButtonListeners();

        // Re-run auto-population after insertion
        setTimeout(() => {
          if (typeof window.manualTestPopulate === "function") {
            window.manualTestPopulate();
          }
        }, 500);
      }
    } else {
      createOrderContent.innerHTML = "";
    }
  }

  // NEW METHOD: Initialize radio button event listeners
  initializeRadioButtonListeners() {
    const radioButtons = document.querySelectorAll(
      'input[name="pickup_same_as_shipping"]'
    );

    radioButtons.forEach((radio) => {
      radio.addEventListener("change", (e) =>
        this.handlePickupAddressToggle(e)
      );
    });
  }

  // NEW METHOD: Handle radio button changes
  handlePickupAddressToggle(event) {
    const isYes = event.target.value === "yes";

    if (isYes) {
      // When "Yes" is selected, auto-populate and hide fields
      this.autoPopulation.collectFormData();
      this.autoPopulation.populateAllForms();
    } else {
      // When "No" is selected, clear and show fields
      this.clearAndShowShipEngineFields();
    }
  }

  createDeviceRow(tbody) {
    const tr = document.createElement("tr");
    tr.innerHTML = `
            <td><input type="text" name="device_type[]" class="form-control" placeholder="e.g., Smartphone"></td>
            <td><input type="text" name="device_brand[]" class="form-control" placeholder="e.g., Apple"></td>
            <td><input type="text" name="device_model[]" class="form-control" placeholder="e.g., iPhone 14"></td>
            <td><input type="text" name="manufacture_year[]" class="form-control" placeholder="e.g., 2023"></td>
            <td><input type="number" name="device_count[]" class="form-control" value="1" min="1"></td>
            <td><button type="button" style="background: #F0F0F0; padding: 10px 18px; border: none; color: red; cursor: pointer;" class="removeRowBtn">❌</button></td>
        `;
    tbody.appendChild(tr);

    tr.querySelector(".removeRowBtn").addEventListener("click", () =>
      tr.remove()
    );
    return tr;
  }

  addDeviceRow() {
    const deviceQuantity = document.getElementById("device_quantity");
    const tbody = document.querySelector("#deviceTable tbody");

    if (!tbody || !deviceQuantity) return;

    const totalRequired = parseInt(deviceQuantity.value, 10) || 0;
    const totalInRows = this.calculateTotalDevicesInRows(tbody);

    if (totalInRows < totalRequired) {
      this.createDeviceRow(tbody);
    } else {
      alert(`You already allocated all ${totalRequired} devices.`);
    }
  }

  adjustDeviceRowQuantities(tbody, targetQuantity) {
    const totalInRows = this.calculateTotalDevicesInRows(tbody);

    if (totalInRows > targetQuantity) {
      const lastRowQtyInput = tbody.querySelector(
        'tr:last-child input[name="device_count[]"]'
      );
      if (lastRowQtyInput) {
        const currentValue = parseInt(lastRowQtyInput.value) || 0;
        const adjustment = totalInRows - targetQuantity;
        lastRowQtyInput.value = Math.max(1, currentValue - adjustment);
      }
    }
  }

  calculateTotalDevicesInRows(tbody) {
    return Array.from(
      tbody.querySelectorAll('input[name="device_count[]"]')
    ).reduce((sum, input) => sum + (parseInt(input.value) || 0), 0);
  }

  setQuantity(quantity) {
    const boxesInput = document.getElementById("boxes_requested");
    if (boxesInput) {
      boxesInput.value = quantity;
    }

    // Update active button
    document.querySelectorAll(".quantity-btn").forEach((btn) => {
      btn.classList.remove("active");
    });
    event.target.classList.add("active");
  }

  // =================
  // FORM SUBMISSION
  // =================

  bindEvents() {
    const form = document.getElementById("phoneDonationForm");
    if (form) {
      form.addEventListener("submit", (e) => this.handleFormSubmission(e));
    }

    // Label download button
    const downloadBtn = document.getElementById("PhoneDonateLabelDownload");
    if (downloadBtn) {
      downloadBtn.addEventListener("click", () => this.downloadShippingLabel());
    }

    // Make methods available globally for inline handlers
    window.nextStep = () => this.nextStep();
    window.goBack = () => this.goBack();
    window.setQuantity = (quantity) => this.setQuantity(quantity);
  }

  async handleFormSubmission(event) {
    const paypalUrl = "https://www.paypal.com/donate/?hosted_button_id=ZRK4M9XGGQZ6G";
    event.preventDefault();
    const deviceQuantity =
      parseInt(document.getElementById("device_quantity")?.value) || 0;
    const hideThisOne = document.getElementById("hideThisOne");
    const PhoneDonateLabelDownload = document.getElementById(
      "PhoneDonateLabelDownload"
    );

    // If quantity is less than 10, use the default label
    if (deviceQuantity <= 10) {
      hideThisOne.style.display = "block";
      PhoneDonateLabelDownload.style.display = "none";
    } else if (deviceQuantity > 10) {
      hideThisOne.style.display = "none";
      PhoneDonateLabelDownload.style.display = "block";
    }

    if (this.isSubmitting) return;

    const form = event.target;
    this.isSubmitting = true;

    const submitBtn = form.querySelector('button[type="submit"]');
    const originalBtnText = submitBtn.textContent;

    try {
      this.setSubmitButtonState(submitBtn, "Processing...", true);

      const donationType = document.querySelector(
        'input[name="donation_type"]:checked'
      )?.value;
      const email = document.getElementById("email")?.value || "TestEmial";
      if (!donationType) {
        throw new Error("No donation type selected");
      }

      // Handle ShipEngine for phone donations
      let shipEngineResult = { success: true, skipped: true };
      if (donationType === "phone") {
        const deviceQuantity =
          parseInt(document.getElementById("device_quantity")?.value) || 0;

        // Only process ShipEngine if quantity > 10 (when shipping is required)
        if (deviceQuantity > 10) {
          try {
            shipEngineResult = await this.processShipEngine();

            // Check if ShipEngine failed
            if (!shipEngineResult.success) {
              // Show specific ShipEngine error
              const errorMessage =
                shipEngineResult.data ||
                shipEngineResult.message ||
                "Shipping label creation failed";
              throw new Error(`Shipping Error: ${errorMessage}`);
            }

            // Store label data for download
            if (shipEngineResult.success && !shipEngineResult.skipped) {
              this.shippingLabelData = shipEngineResult;
            }
          } catch (shipEngineError) {
            // Re-throw with more context
            throw new Error(
              shipEngineError.message ||
              "Shipping label creation failed (unknown error)"
            );
          }
        }
      }

      // Only submit the main form if ShipEngine succeeded (or was skipped)
      const result = await this.submitDonationForm(
        form,
        donationType,
        shipEngineResult
      );

      if (result.success) {
        if (donationType === "money") {
          window.location.href = paypalUrl; // 🚀 go straight to PayPal
          return; // stop everything else
        }

        this.showSuccessScreen(donationType, email);
        form.reset();
      } else {
        let errorMessage =
          result.data || result.message || "Form submission failed";

        if (typeof errorMessage === "object") {
          errorMessage = JSON.stringify(errorMessage);
        }

        throw new Error(errorMessage);
      }
    } catch (shipEngineError) {
      console.error("🚨 ShipEngine raw error object:", shipEngineError);

      let msg = shipEngineError.message || shipEngineError;

      // Try to unwrap WordPress AJAX response if it exists
      if (shipEngineError.responseText) {
        console.error("🚨 Full server response:", shipEngineError.responseText);
        try {
          const parsed = JSON.parse(shipEngineError.responseText);
          msg = parsed.data || parsed.message || msg;
        } catch (e) {
          msg = shipEngineError.responseText;
        }
      }

      this.showError(form, `Form submission failed: ${msg}`);

      // Reset form state but don't clear form data
      this.resetSubmissionState();
    } finally {
      this.isSubmitting = false;
      this.setSubmitButtonState(submitBtn, originalBtnText, false);
    }
  }
  // Add this new method to handle submission state reset
  resetSubmissionState() {
    // Don't reset the entire form, just the submission state
    // This allows users to correct their information and resubmit
    const form = document.getElementById("phoneDonationForm");

    // Remove any existing error messages after a delay
    setTimeout(() => {
      const errorMessages = form.querySelectorAll(".form-error-message");
      errorMessages.forEach((msg) => {
        msg.style.opacity = "0.7";
      });
    }, 10000);
  }

  // FIXED: Clear and show ShipEngine fields
  clearAndShowShipEngineFields() {
    const forms = this.autoPopulation.findAllShipEngineForms();

    forms.forEach((form) => {
      const addressFields = [
        "ship_from_name",
        "ship_from_address1",
        "ship_from_address",
        "ship_from_city",
        "ship_from_state",
        "ship_from_zip",
        "ship_from_postal_code",
        "ship_from_phone",
      ];

      addressFields.forEach((fieldName) => {
        const field = form.querySelector(
          `input[name="${fieldName}"], select[name="${fieldName}"]`
        );
        if (field) {
          // Clear the field
          field.value = "";

          // Show the field and its wrapper
          this.showField(field);

          // Remove any hidden inputs that might have been created for auto-population
          const hiddenInput = form.querySelector(
            `input[type="hidden"][name="${fieldName}"]`
          );
          if (hiddenInput) {
            hiddenInput.remove();
          }

          // Ensure the field is properly enabled and can be submitted
          field.disabled = false;
          field.readOnly = false;

          // Make sure the field is included in form serialization
          field.setAttribute("data-manual-entry", "true");

          // Trigger change events to update any dependent functionality
          field.dispatchEvent(new Event("change", { bubbles: true }));
          field.dispatchEvent(new Event("input", { bubbles: true }));
        }
      });
    });
  }

  // FIXED: Show field method
  showField(field) {
    const wrapper = field.closest(".form-group, .field-wrapper, p, div");
    if (wrapper) {
      // Reset all hiding styles
      wrapper.style.display = "";
      wrapper.style.opacity = "";
      wrapper.style.pointerEvents = "";
      wrapper.style.height = "";
      wrapper.style.overflow = "";
      wrapper.style.margin = "";
      wrapper.style.padding = "";
      wrapper.style.visibility = "";
    } else {
      // Reset field styles
      field.style.display = "";
      field.style.opacity = "";
      field.style.pointerEvents = "";
      field.style.height = "";
      field.style.visibility = "";
    }
  }

  // UPDATED: processShipEngine method to ensure manual fields are captured
  // DEBUGGING: Add this method to your DonationFormManager class
  debugFormFields() {
    console.log("=== DEBUGGING FORM FIELDS ===");

    // Find all forms on the page
    const allForms = document.querySelectorAll("form");
    console.log("Total forms on page:", allForms.length);

    allForms.forEach((form, index) => {
      console.log(
        `Form ${index + 1}:`,
        form.id || "No ID",
        form.className || "No class"
      );

      // Check for ship_from fields in each form
      const shipFields = form.querySelectorAll(
        'input[name*="ship_from"], select[name*="ship_from"]'
      );
      if (shipFields.length > 0) {
        console.log(
          `  Found ${shipFields.length} ship_from fields in form ${index + 1}:`
        );
        shipFields.forEach((field) => {
          console.log(
            `    ${field.name}: "${field.value}" (type: ${field.type})`
          );
        });
      }
    });

    // Check what the current method finds
    const foundForms = this.autoPopulation.findAllShipEngineForms();
    console.log("Forms found by findAllShipEngineForms:", foundForms.length);

    foundForms.forEach((form, index) => {
      console.log(`ShipEngine Form ${index + 1}:`, form.id || "No ID");
      const fields = form.querySelectorAll(
        'input[name*="ship_from"], select[name*="ship_from"]'
      );
      fields.forEach((field) => {
        console.log(`  ${field.name}: "${field.value}"`);
      });
    });
  }

  // FIXED: Updated processShipEngine method
  async processShipEngine() {
    return new Promise((resolve, reject) => {
      // Debug first
      this.debugFormFields();

      // Try multiple ways to find the correct form
      let shipEngineForm =
        document.getElementById("shipengine-label-form") ||
        document.querySelector(".shipengine-form") ||
        document.querySelector('form[name*="shipengine"]') ||
        // NEW: Look for any form that contains ship_from fields
        document
          .querySelector('form input[name*="ship_from"]')
          ?.closest("form");

      // If still not found, try to find the form that contains the visible fields
      if (!shipEngineForm) {
        const allForms = document.querySelectorAll("form");
        for (let form of allForms) {
          const shipFields = form.querySelectorAll('input[name*="ship_from"]');
          if (shipFields.length > 0) {
            // Check if any of these fields have values
            const hasValues = Array.from(shipFields).some(
              (field) => field.value.trim() !== ""
            );
            if (hasValues) {
              shipEngineForm = form;
              console.log(
                "Found form with ship_from fields that have values:",
                form
              );
              break;
            }
          }
        }
      }

      if (!shipEngineForm) {
        console.error("No ShipEngine form found with ship_from fields");
        reject(new Error("ShipEngine form not found"));
        return;
      }

      console.log("Using form:", shipEngineForm.id || "No ID", shipEngineForm);

      const nonce = this.findShipEngineNonce(shipEngineForm);
      if (!nonce) {
        reject(new Error("Security token not found"));
        return;
      }

      // FIXED: Manually collect ALL form data, not just from one form
      const formParams = {};

      // Collect from the found form
      const formData = new FormData(shipEngineForm);
      for (let [key, value] of formData.entries()) {
        formParams[key] = value;
      }
      console.log(formParams);
      // 🔥 FIX: ShipEngine requires first_name and last_name, not just ship_from_name
      // if (formParams["ship_from_name"]) {
      //     const fullName = formParams["ship_from_name"].trim().split(" ");
      //     formParams["ship_from_first_name"] = fullName[0];
      //     formParams["ship_from_last_name"] = fullName.slice(1).join(" ") || "";
      //     console.log("Split name into:", formParams["ship_from_first_name"], formParams["ship_from_last_name"]);
      // }

      // ADDITIONAL: If we're in manual entry mode, make sure we get all visible ship_from fields
      const radioNo = document.querySelector(
        'input[name="pickup_same_as_shipping"][value="no"]'
      );
      if (radioNo && radioNo.checked) {
        console.log(
          "Manual entry mode - collecting all ship_from fields from entire page"
        );

        // Get ALL ship_from fields from the entire document, not just one form
        const allShipFields = document.querySelectorAll(
          'input[name*="ship_from"], select[name*="ship_from"]'
        );
        allShipFields.forEach((field) => {
          if (field.value && field.name) {
            formParams[field.name] = field.value;
            console.log(`Collected ${field.name}: ${field.value}`);
          }
        });
      }

      // Also collect other necessary fields that might be outside the shipengine form
      const otherFields = document.querySelectorAll(
        'input[name="boxes_requested"], select[name="service_code"],input[name="ship_from_address2"], input[name="weight_value"], input[name="length"], input[name="width"], input[name="height"], input[name = "pickup_email"], input[name = "pickup_phone"], textarea[name = "pickup_notes"], input[name = "pickup_start_time"], input[name = "pickup_end_time"]'
      );
      otherFields.forEach((field) => {
        if (field.value && field.name && !formParams[field.name]) {
          formParams[field.name] = field.value;
          console.log(`Added additional field ${field.name}: ${field.value}`);
        }
      });

      console.log("Final formParams being sent:", formParams);

      jQuery.ajax({
        url: phoneDonationAjax.ajaxurl,
        type: "POST",
        data: {
          action: "shipengine_create_and_pickup", // or "shipengine_create_shipment_and_label"
          _wpnonce: phoneDonationAjax.nonce, // ✅ use nonce, not _wpnonce
          ...formParams,
        },
        success: (response) => {
          try {
            const result =
              typeof response === "string" ? JSON.parse(response) : response;
            console.log("ShipEngine API full response:", result);
            if (result.success === false) {
              // 🔑 Extract a meaningful error message
              let errorMsg = "Server error";
              if (result.data?.errors) {
                errorMsg = result.data.errors.map((e) => e.message).join(", ");
              } else if (result.message) {
                errorMsg = result.message;
              } else if (typeof result.data === "string") {
                errorMsg = result.data;
              }

              reject(new Error(errorMsg));
              return;
            }

            resolve(result);
          } catch (e) {
            reject(new Error("Invalid response: " + e.message));
          }
        },
        error: (xhr, status, error) => {
          let errorMessage = "Server error";

          console.log("Raw XHR error:", xhr);
          console.log("Status:", status);
          console.log("Error text:", error);

          try {
            const response = JSON.parse(xhr.responseText);
            console.log("Parsed response:", response);
            errorMessage = response.data || response.message || errorMessage;
          } catch (e) {
            errorMessage = xhr.responseText || error || errorMessage;
          }

          reject(new Error(errorMessage));
        },
      });
    });
  }

  // Call this method to debug what's happening
  // Add this to your form submission handler temporarily:
  // this.debugFormFields();

  setSubmitButtonState(button, text, disabled) {
    button.textContent = text;
    button.disabled = disabled;
  }

  // Update the showError method to be more user-friendly
  showError(form, message) {
    // Remove existing error messages
    const existingErrors = form.querySelectorAll(".form-error-message");
    existingErrors.forEach((error) => error.remove());

    const errorContainer = document.createElement("div");
    errorContainer.className = "form-error-message";
    errorContainer.innerHTML = `
            <div style="
                background: #fee; 
                border: 1px solid #fcc; 
                border-radius: 4px; 
                padding: 12px; 
                margin: 15px 0; 
                color: #c00;
                font-weight: 500;
            ">
                <strong>Submission Failed:</strong> ${message}
            </div>
        `;

    form.prepend(errorContainer);

    // Scroll to error message
    errorContainer.scrollIntoView({ behavior: "smooth", block: "center" });

    // Auto-remove after 30 seconds instead of 5
    setTimeout(() => {
      if (errorContainer.parentNode) {
        errorContainer.remove();
      }
    }, 30000);
  }

  findShipEngineNonce(form) {
    const nonceSelectors = [
      'input[name="_wpnonce"]',
      'input[name="shipengine_nonce"]',
      "#shipengine_nonce",
    ];

    for (const selector of nonceSelectors) {
      const field =
        form.querySelector(selector) || document.querySelector(selector);
      if (field?.value) {
        return field.value;
      }
    }
    return null;
  }

  async submitDonationForm(form, donationType, shipEngineResult) {
    const formData = new FormData(form);
    // formData.append("action", "submit_phone_donation");
    // formData.append("security", phoneDonationAjax.nonce);
    formData.append("action", "submit_donor_form");
    formData.append("nonce", phoneDonationAjax.donation_nonce);

    if (
      donationType === "phone" &&
      shipEngineResult.success &&
      !shipEngineResult.skipped
    ) {
      formData.append(
        "shipengine_data",
        JSON.stringify(shipEngineResult.data || shipEngineResult)
      );
    }

    try {
      const response = await fetch(phoneDonationAjax.ajaxurl, {
        method: "POST",
        body: formData,
      });

      // ✅ If WordPress returned 400/500, capture the actual response text
      if (!response.ok) {
        const errorText = await response.text(); // could be JSON or HTML
        console.error("Donation AJAX error:", {
          status: response.status,
          statusText: response.statusText,
          body: errorText,
        });

        // Try to parse JSON error if possible
        try {
          const jsonError = JSON.parse(errorText);
          throw new Error(
            jsonError.data || jsonError.message || "Donation request failed"
          );
        } catch {
          throw new Error(errorText || "Donation request failed");
        }
      }

      return await response.json();
    } catch (err) {
      console.error("submitDonationForm caught error:", err);
      throw err; // rethrow so caller sees the error
    }
  }

  showSuccessScreen(donationType, email) {

    // Hide all steps first
    document.querySelectorAll(".form-step").forEach(step => step.classList.remove("active"));
    console.log("Showing success screen for:", donationType, email);

    // Success screen mapping (exclude money, since it redirects)
    const successScreens = {
      phone: "step3_phone",
      drop_off_location: "step3_dropoff",
      welcome_kit: "step3_welcome_kit",
    };

    const emailLinks = {
      phone: "successEmailLink_phone",
      drop_off_location: "successEmailLink_dropoff",
      welcome_kit: "successEmailLink_welcome_kit",
    };

    const successScreenId = successScreens[donationType];
    const linkId = emailLinks[donationType];

    console.log("Mapped success screen ID:", successScreenId);
    console.log("Success screen ID:", successScreenId, "Link ID:", linkId);

    if (successScreenId) {
      // Show the correct success screen
      this.showStep(successScreenId);

      // Update email link if available
      if (linkId && email) {
        const linkElement = document.getElementById(linkId);
        if (linkElement) {
          linkElement.href = `mailto:${email}`;
          linkElement.textContent = email;
        }
      }
    }
  }



  resetForm() {
    const form = document.getElementById("phoneDonationForm");
    form.reset();
    this.showStep("step1");
    //this.updateStepperProgress(1);
  }

  // =================
  // LABEL DOWNLOAD
  // =================

  downloadShippingLabel() {
    if (!this.shippingLabelData) {
      alert(
        "No shipping label available for download. Please try creating the shipment again."
      );
      return;
    }

    // Try multiple possible paths for the label URL/data
    const labelUrl = this.extractLabelUrl(this.shippingLabelData);
    const labelBase64 = this.extractLabelBase64(this.shippingLabelData);

    if (labelUrl) {
      this.downloadFromUrl(labelUrl);
    } else if (labelBase64) {
      this.downloadFromBase64(labelBase64);
    } else {
      // Fallback: make AJAX request to get label
      this.downloadViaAjax();
    }
  }

  extractLabelUrl(data) {
    // Try common paths where ShipEngine might store the label URL
    const paths = [
      "data.label_download.pdf",
      "label_download.pdf",
      "data.label_url",
      "label_url",
      "data.labels[0].label_download.pdf",
      "labels[0].label_download.pdf",
    ];

    for (const path of paths) {
      const url = this.getNestedValue(data, path);
      if (url && (url.startsWith("http") || url.startsWith("https"))) {
        return url;
      }
    }
    return null;
  }

  extractLabelBase64(data) {
    // Try common paths for base64 label data
    const paths = [
      "data.label_download.base64",
      "label_download.base64",
      "data.label_base64",
      "label_base64",
      "data.labels[0].label_download.base64",
      "labels[0].label_download.base64",
    ];

    for (const path of paths) {
      const base64 = this.getNestedValue(data, path);
      if (base64 && typeof base64 === "string" && base64.length > 100) {
        return base64;
      }
    }
    return null;
  }

  getNestedValue(obj, path) {
    return path.split(".").reduce((current, key) => {
      if (key.includes("[") && key.includes("]")) {
        const [arrayKey, index] = key.split("[");
        const arrayIndex = parseInt(index.replace("]", ""));
        return current?.[arrayKey]?.[arrayIndex];
      }
      return current?.[key];
    }, obj);
  }

  downloadFromUrl(url) {
    const button = document.getElementById("PhoneDonateLabelDownload");
    const originalText = button.textContent;

    button.textContent = "Downloading...";
    button.disabled = true;

    // Create invisible link and trigger download
    const link = document.createElement("a");
    link.href = url;
    link.download = `shipping-label-${Date.now()}.pdf`;
    link.target = "_blank";

    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);

    setTimeout(() => {
      button.textContent = originalText;
      button.disabled = false;
    }, 2000);
  }

  downloadFromBase64(base64Data) {
    try {
      // Convert base64 to blob
      const byteCharacters = atob(base64Data);
      const byteNumbers = new Array(byteCharacters.length);

      for (let i = 0; i < byteCharacters.length; i++) {
        byteNumbers[i] = byteCharacters.charCodeAt(i);
      }

      const byteArray = new Uint8Array(byteNumbers);
      const blob = new Blob([byteArray], { type: "application/pdf" });

      // Create download link
      const url = URL.createObjectURL(blob);
      const link = document.createElement("a");
      link.href = url;
      link.download = `shipping-label-${Date.now()}.pdf`;

      document.body.appendChild(link);
      link.click();
      document.body.removeChild(link);

      // Clean up
      URL.revokeObjectURL(url);
    } catch (error) {
      console.error("Error downloading base64 label:", error);
      alert("Error processing label data. Please try again.");
    }
  }

  downloadViaAjax() {
    const button = document.getElementById("PhoneDonateLabelDownload");
    const originalText = button.textContent;

    button.textContent = "Preparing Download...";
    button.disabled = true;

    jQuery.ajax({
      url: phoneDonationAjax.ajaxurl,
      type: "POST",
      data: {
        action: "download_shipping_label",
        security: phoneDonationAjax.nonce,
        label_data: JSON.stringify(this.shippingLabelData),
      },
      success: (response) => {
        try {
          const result =
            typeof response === "string" ? JSON.parse(response) : response;

          if (result.success && result.data.download_url) {
            this.downloadFromUrl(result.data.download_url);
          } else if (result.success && result.data.base64) {
            this.downloadFromBase64(result.data.base64);
          } else {
            alert(
              "Unable to retrieve label for download: " +
              (result.data?.message || "Unknown error")
            );
          }
        } catch (error) {
          console.error("Download response error:", error);
          alert("Error processing download response.");
        }
      },
      error: (xhr, status, error) => {
        console.error("Download AJAX error:", error);
        alert("Failed to download label. Please contact support.");
      },
      complete: () => {
        setTimeout(() => {
          button.textContent = originalText;
          button.disabled = false;
        }, 1000);
      },
    });
  }

  // =================
  // SHIPENGINE INTEGRATION & AUTO-POPULATION
  // =================

  initializeShipEngineIntegration() {
    // Auto-population will be handled by setupAutoPopulation
  }

  setupAutoPopulation() {
    this.autoPopulation = new AutoPopulationManager(this);
  }
}

class AutoPopulationManager {
  constructor(donationFormManager) {
    this.formData = {};
    this.populationAttempted = false;
    this.debugMode = true;
    this.donationFormManager = donationFormManager; // Reference to parent

    this.init();
  }

  init() {
    this.bindEvents();
    this.checkInitialState();
    this.setupGlobalFunctions();
  }

  debugLog(message, data = "") {
    if (this.debugMode) {
      console.log("[AUTO-POPULATE]", message, data);
    }
  }

  collectFormData() {
    this.formData = {
      firstName: this.getFieldValue("first_name"),
      lastName: this.getFieldValue("last_name"),
      email: this.getFieldValue("email"),
      phone: this.getFieldValue("phone"),
      streetAddress: this.getFieldValue("street_address"),
      city: this.getFieldValue("city"),
      state: this.getFieldValue("state"),
      postalCode: this.getFieldValue("postal_code"),
      streetAddress2: this.getFieldValue("street_address_2"),
    };

    this.debugLog("Data collected:", this.formData);
    return this.formData;
  }

  getFieldValue(id) {
    const field = document.getElementById(id);
    return field?.value || "";
  }

  findAllShipEngineForms() {
    const allForms = [];
    const selectors = [
      "#shipengine-shipment-form",
      ".shipengine-form",
      'form[id*="shipengine"]',
      'form[class*="shipengine"]',
    ];

    // Try specific selectors
    selectors.forEach((selector) => {
      document.querySelectorAll(selector).forEach((form) => {
        if (!allForms.includes(form)) {
          allForms.push(form);
          this.debugLog("Form found with selector:", selector);
        }
      });
    });

    // Search for forms with ship_from fields
    document.querySelectorAll("form").forEach((form) => {
      if (
        form.querySelector('input[name*="ship_from"]') &&
        !allForms.includes(form)
      ) {
        allForms.push(form);
        this.debugLog("Form found by searching for ship_from fields");
      }
    });

    this.debugLog("Total forms found:", allForms.length);
    return allForms;
  }

  // UPDATED: Check radio button state before populating
  populateForm(form, formIndex) {
    this.debugLog(`Populating form #${formIndex + 1}:`, form);

    // Check if radio button exists and is set to "no"
    const radioNo = document.querySelector(
      'input[name="pickup_same_as_shipping"][value="no"]'
    );
    if (radioNo && radioNo.checked) {
      this.debugLog(
        `Form #${formIndex + 1} skipped - user selected manual entry`
      );
      return 0;
    }

    if (!this.formData.firstName && !this.formData.lastName) {
      this.debugLog(`No data to populate in form #${formIndex + 1}`);
      return 0;
    }

    let populated = 0;
    const fieldMappings = [
      {
        source: this.formData.firstName,
        targets: ["ship_from_first_name"],
      },
      {
        source: this.formData.lastName,
        targets: ["ship_from_last_name"],
      },
      {
        source: `${this.formData.firstName} ${this.formData.lastName}`.trim(),
        targets: ["ship_from_name"],
      },
      {
        source: this.formData.streetAddress,
        targets: ["ship_from_address1", "ship_from_address"],
      },
      { source: this.formData.city, targets: ["ship_from_city"] },
      { source: this.formData.state, targets: ["ship_from_state"] },
      {
        source: this.formData.postalCode,
        targets: ["ship_from_zip", "ship_from_postal_code"],
      },
      { source: this.formData.phone, targets: ["ship_from_phone"] },
      { source: this.formData.email, targets: ["pickup_email"] },
      { source: this.formData.phone, targets: ["pickup_phone"] },
      { source: this.formData.streetAddress2, targets: ["ship_from_address2"] },
    ];

    fieldMappings.forEach((mapping) => {
      if (mapping.source?.trim()) {
        mapping.targets.forEach((targetName) => {
          const field = form.querySelector(
            `input[name="${targetName}"], select[name="${targetName}"]`
          );
          if (field && !field.value) {
            field.value = mapping.source;
            field.dispatchEvent(new Event("change"));
            field.dispatchEvent(new Event("input"));

            this.debugLog(
              `Populated field in form #${formIndex + 1}:`,
              targetName,
              "with value:",
              mapping.source
            );
            this.hideField(field);
            populated++;
          }
        });
      }
    });

    this.debugLog(`Fields populated in form #${formIndex + 1}:`, populated);
    return populated;
  }

  hideField(field) {
    const wrapper = field.closest(".form-group, .field-wrapper, p, div");
    if (wrapper) {
      wrapper.style.display = "none";
    } else {
      field.style.display = "none";
    }
  }

  populateAllForms() {
    this.debugLog("Attempting to populate all forms...");

    const forms = this.findAllShipEngineForms();
    if (forms.length === 0) {
      this.debugLog("No ShipEngine forms found");
      return false;
    }

    let totalPopulated = 0;
    forms.forEach((form, index) => {
      totalPopulated += this.populateForm(form, index);
    });

    this.debugLog("Total fields populated across all forms:", totalPopulated);
    this.populationAttempted = true;
    return totalPopulated > 0;
  }

  startContinuousCheck() {
    let attempts = 0;
    const maxAttempts = 60; // 30 seconds with 500ms intervals

    const checkInterval = setInterval(() => {
      attempts++;
      this.debugLog("Check attempt:", attempts);

      if (this.populateAllForms()) {
        this.debugLog("Forms populated successfully, stopping checks");
        clearInterval(checkInterval);
        return;
      }

      if (attempts >= maxAttempts) {
        this.debugLog("Max attempts reached, stopping checks");
        clearInterval(checkInterval);
        return;
      }
    }, 500);
  }

  bindEvents() {
    // Hook into button clicks
    document.addEventListener("click", (event) => {
      const button = event.target;

      if (
        button.matches('button, input[type="button"], input[type="submit"]')
      ) {
        this.debugLog("Button clicked:", button.textContent || button.value);

        const buttonText = (
          button.textContent +
          " " +
          (button.value || "") +
          " " +
          (button.getAttribute("onclick") || "")
        ).toLowerCase();

        if (
          buttonText.includes("next") ||
          buttonText.includes("step") ||
          buttonText.includes("continue")
        ) {
          this.debugLog("Next button detected, collecting data");
          this.collectFormData();

          setTimeout(() => {
            this.startContinuousCheck();
          }, 500);
        }
      }
    });
  }

  checkInitialState() {
    setTimeout(() => {
      if (document.getElementById("first_name")) {
        this.collectFormData();
      }

      if (document.querySelector('form input[name*="ship_from"]')) {
        this.debugLog("ShipEngine forms detected on page load");
        this.populateAllForms();
      }
    }, 1000);
  }

  setupGlobalFunctions() {
    window.manualTestPopulate = () => {
      this.collectFormData();
      this.populateAllForms();
    };

    window.checkAvailableForms = () => {
      const forms = this.findAllShipEngineForms();
      this.debugLog("Available forms count:", forms.length);
      forms.forEach((form, index) => {
        this.debugLog(`Form #${index + 1}:`, form);
      });
      return forms.length;
    };

    this.debugLog("Global functions setup complete");
  }
}

// Initialize the system when DOM is ready
document.addEventListener("DOMContentLoaded", () => {
  new DonationFormManager();
});

// jQuery ready fallback for compatibility
if (typeof jQuery !== "undefined") {
  jQuery(document).ready(() => {
    // Additional jQuery-specific initialization if needed
  });
}
