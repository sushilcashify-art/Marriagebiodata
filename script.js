    async function downloadPDF_1() {
        const { jsPDF } = window.jspdf;
        const content = document.getElementById("content_1");

        // Adjust canvas size to match A4 aspect ratio
        const canvas = await html2canvas(content, {
            scale: 2,                  // Higher scale for better quality
            useCORS: true,             // Enable cross-origin images
            scrollX: -window.scrollX,  // Adjust scroll positions
            scrollY: -window.scrollY
        });

        // Calculate dimensions for A4 format
        const imgWidth = 190;            // Width in mm for A4 with padding
        const imgHeight = (canvas.height * imgWidth) / canvas.width;

        const pdf = new jsPDF("p", "mm", "a4");
        
        // Add image to PDF with calculated dimensions
        pdf.addImage(canvas.toDataURL("image/png"), "PNG", 10, 10, imgWidth, imgHeight); // Add margins if needed

        pdf.save("simple.pdf");
    }  
    
    
    async function downloadPDF_2() {
        const { jsPDF } = window.jspdf;
        const content = document.getElementById("content_2");

        // Adjust canvas size to match A4 aspect ratio
        const canvas = await html2canvas(content, {
            scale: 2,                  // Higher scale for better quality
            useCORS: true,             // Enable cross-origin images
            scrollX: -window.scrollX,  // Adjust scroll positions
            scrollY: -window.scrollY
        });

        // Calculate dimensions for A4 format
        const imgWidth = 190;            // Width in mm for A4 with padding
        const imgHeight = (canvas.height * imgWidth) / canvas.width;

        const pdf = new jsPDF("p", "mm", "a4");
        
        // Add image to PDF with calculated dimensions
        pdf.addImage(canvas.toDataURL("image/png"), "PNG", 10, 10, imgWidth, imgHeight); // Add margins if needed

        pdf.save("withPhoto.pdf");
    }  
    
       
    async function downloadPDF_3() {
        const { jsPDF } = window.jspdf;
        const content = document.getElementById("content_3");

        // Adjust canvas size to match A4 aspect ratio
        const canvas = await html2canvas(content, {
            scale: 2,                  // Higher scale for better quality
            useCORS: true,             // Enable cross-origin images
            scrollX: -window.scrollX,  // Adjust scroll positions
            scrollY: -window.scrollY
        });

        // Calculate dimensions for A4 format
        const imgWidth = 190;            // Width in mm for A4 with padding
        const imgHeight = (canvas.height * imgWidth) / canvas.width;

        const pdf = new jsPDF("p", "mm", "a4");
        
        // Add image to PDF with calculated dimensions
        pdf.addImage(canvas.toDataURL("image/png"), "PNG", 10, 10, imgWidth, imgHeight); // Add margins if needed

        pdf.save("goodlooking.pdf");
    } 
       
        
    async function downloadPDF_4() {
        const { jsPDF } = window.jspdf;
        const content = document.getElementById("content_4");

        // Adjust canvas size to match A4 aspect ratio
        const canvas = await html2canvas(content, {
            scale: 2,                  // Higher scale for better quality
            useCORS: true,             // Enable cross-origin images
            scrollX: -window.scrollX,  // Adjust scroll positions
            scrollY: -window.scrollY
        });

        // Calculate dimensions for A4 format
        const imgWidth = 190;            // Width in mm for A4 with padding
        const imgHeight = (canvas.height * imgWidth) / canvas.width;

        const pdf = new jsPDF("p", "mm", "a4");
        
        // Add image to PDF with calculated dimensions
        pdf.addImage(canvas.toDataURL("image/png"), "PNG", 10, 10, imgWidth, imgHeight); // Add margins if needed

        pdf.save("myfile-a4.pdf");
    }   
       
        
    async function downloadPDF_5() {
        const { jsPDF } = window.jspdf;
        const content = document.getElementById("content_5");

        // Adjust canvas size to match A4 aspect ratio
        const canvas = await html2canvas(content, {
            scale: 2,                  // Higher scale for better quality
            useCORS: true,             // Enable cross-origin images
            scrollX: -window.scrollX,  // Adjust scroll positions
            scrollY: -window.scrollY
        });

        // Calculate dimensions for A4 format
        const imgWidth = 190;            // Width in mm for A4 with padding
        const imgHeight = (canvas.height * imgWidth) / canvas.width;

        const pdf = new jsPDF("p", "mm", "a4");
        
        // Add image to PDF with calculated dimensions
        pdf.addImage(canvas.toDataURL("image/png"), "PNG", 10, 10, imgWidth, imgHeight); // Add margins if needed

        pdf.save("myfile-a4.pdf");
    }   
    async function downloadPDF_6() {
        const { jsPDF } = window.jspdf;
        const content = document.getElementById("content_6");

        // Adjust canvas size to match A4 aspect ratio
        const canvas = await html2canvas(content, {
            scale: 2,                  // Higher scale for better quality
            useCORS: true,             // Enable cross-origin images
            scrollX: -window.scrollX,  // Adjust scroll positions
            scrollY: -window.scrollY
        });

        // Calculate dimensions for A4 format
        const imgWidth = 190;            // Width in mm for A4 with padding
        const imgHeight = (canvas.height * imgWidth) / canvas.width;

        const pdf = new jsPDF("p", "mm", "a4");
        
        // Add image to PDF with calculated dimensions
        pdf.addImage(canvas.toDataURL("image/png"), "PNG", 10, 10, imgWidth, imgHeight); // Add margins if needed

        pdf.save("myfile-a4.pdf");
    }