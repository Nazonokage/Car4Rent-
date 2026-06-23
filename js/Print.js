document.addEventListener('DOMContentLoaded', function() {
    const printButtons = document.querySelectorAll('.print-btn');

    printButtons.forEach(button => {
        button.addEventListener('click', function(event) {
            const carId = button.dataset.id;
            const carImage = button.dataset.image; // Image URL from data attribute
            const carModel = button.dataset.model;
            const rentStartDate = button.dataset.start;
            const rentEndDate = button.dataset.end;
            const totalDays = button.dataset.days;
            const totalPrice = button.dataset.price;
            const status = button.dataset.status;

            // Create a new PDF document
            const { jsPDF } = window.jspdf;
            const doc = new jsPDF();

            // Default image URL
            const defaultImgSrc = "uploads/1default.jpg"; // Your default image

            // Function to load image
            function loadImage(imageSrc) {
                return new Promise((resolve, reject) => {
                    const img = new Image();
                    img.src = imageSrc;
                    img.onload = function() {
                        resolve(img);
                    };
                    img.onerror = function() {
                        reject("Image failed to load");
                    };
                });
            }

            // Try to load the car image or fallback to default
            async function handleImage() {
                try {
                    const img = await loadImage(carImage);
                    doc.addImage(img, 'JPEG', 15, 15, 60, 45);
                } catch (error) {
                    alert("Unable to load the car image. Using default image.");
                    const defaultImg = await loadImage(defaultImgSrc);
                    doc.addImage(defaultImg, 'JPEG', 15, 15, 60, 45);
                }
                // Add the text details
                doc.setFontSize(14);
                doc.text(`Car Model: ${carModel}`, 15, 70);
                doc.text(`Rent Start Date: ${rentStartDate}`, 15, 80);
                doc.text(`Rent End Date: ${rentEndDate}`, 15, 90);
                doc.text(`Total Days: ${totalDays}`, 15, 100);
                doc.text(`Total Price: ${totalPrice} USD`, 15, 110);
                doc.text(`Status: ${status}`, 15, 120);

                // Trigger download of the PDF
                doc.save(`${carModel}_RentalDetails.pdf`);
            }

            // Call the function to handle image loading and PDF generation
            handleImage();
        });
    });
});
