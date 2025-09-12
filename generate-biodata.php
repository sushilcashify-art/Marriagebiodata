<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $targetDir = "uploads/"; // Folder to store uploaded images
    $targetFile = $targetDir . basename($_FILES["file"]["name"]);
    
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

    // Check if file is an actual image
    $check = getimagesize($_FILES["file"]["tmp_name"]);
    if ($check !== false) {
        
        $uploadOk = 1;
    } else {
        
        $uploadOk = 0;
    }

    // Check if file already exists
    if (file_exists($targetFile)) {
     //   echo "Sorry, file already exists.";
        $uploadOk = 0;
    }

    // Check file size (limit to 2MB)
    if ($_FILES["file"]["size"] > 2000000) {
     //   echo "Sorry, your file is too large.";
        $uploadOk = 0;
    }

    // Allow certain file formats
    if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
    //    echo "Sorry, only JPG, JPEG, PNG, and GIF files are allowed.";
        $uploadOk = 0;
    }

    // Attempt to upload if everything is OK
    if ($uploadOk == 1) {
        if (move_uploaded_file($_FILES["file"]["tmp_name"], $targetFile)) {
           $filename= htmlspecialchars(basename($_FILES["file"]["name"]));
        //    echo "The file " . $filename . " has been uploaded.";
        } else {
       //     echo "Sorry, there was an error uploading your file.";
        }
    }
}

//echo "hello sir your details is";
//echo "hello sir your details is";
$name =$_POST['name'];
$height =$_POST['height'];
$colure =$_POST['colure'];
$cast =$_POST['cast'];
$dob =$_POST['dob'];
$education =$_POST['education'];
$university =$_POST['university'];
$occupation =$_POST['occupation'];
$income =$_POST['income'];
$fname =$_POST['fname'];
$fo =$_POST['fo'];
$mname =$_POST['mn'];
$mo =$_POST['mo'];
$brother =$_POST['br'];
$sister =$_POST['sis'];
$email =$_POST['email'];
$phone =$_POST['phone'];
$addresh =$_POST['ad'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Create and download your biodata online. Easy-to-use bio data editor for job applications or marriage proposals.">
    <meta name="keywords" content="biodata editor, online biodata, create biodata, resume editor">
    <title>Online BioData Editor | Create and Download BioData</title>
    

</head>

<body>

<style>

body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;    
   /* background-color: #f0f0f0; */      
    }
    
    @media print{
           * {
              margin:0px;
              padding:0px; -webkit-print-color-adjust: exact; /* For Webkit-based browsers */
                print-color-adjust: exact; /* For other browsers */
            }
            
       button{
                display:none;
             }
             
            footer{
                display:none;
            }                    
    }  
     
.btn{
    display:flex;
    justify-content:center ;
    align-items:center;    
}

    button{        
            padding: 10px 20px;
            margin-bottom: 50px;           
            background-color: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
            font-size: 16px;
        }
        
    .button:hover {
            background-color: #45a049;
        }
        
     .bd_1{ 
          background-color: #f4f4f4;           
          font-size:20px;
          color:#607D8B;          
          border:8px solid #607D8B;                           
        }
        
      .bd_2{                               
            background-color: #f4f4f4;   
            font-size:20px;    
            border:8px solid #4CAF50;                        
        }
      .bd_3{            
            font-size:19.5px;
            color:white;                                              
            border: 8px solid transparent;
            background: linear-gradient(to right, maroon, blue);
            background-clip: border-box;
            -webkit-background-clip: border-box; /* Safari compatibility */ 
        }
        
       .bd_4{           
            font-size:22px;               
            font-family:fantasy ;
            border: 8px solid transparent;
         /*   background: linear-gradient(to right, #6A1B91,#007bff);*/
            background: linear-gradient(45deg, #FFD700, #FFA500, #FFD700); 
            background-clip: border-box;
            -webkit-background-clip: border-box; /* Safari compatibility */
            color:maroon;
        }
        .bd_5{
            font-size:14px;
            font-family:fantasy ;
            border: 8px solid transparent;
            background: linear-gradient(45deg, maroon, blue); 
            background-clip: border-box;
            -webkit-background-clip: border-box; /* Safari compatibility */
       color:white;
        }
        
        .bd_6{
           font-size:16px;                         
        }
                     
       .Biodata{ 
        
          width: 698px; /* A4 width in pixels */
          height: 1027px; /* A4 height in pixels */
          padding: 40px;    
          margin:20px auto;  
          box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    /*position:relative;  To fix absolute elements */
          font-family:fantasy ;
          border-radius: 8px;
          box-sizing:border-box ;
          break-after:page;
          align-items:center;
          justify-content:center;
         }

       .Biodata-title {
          text-align: center;
          margin-bottom: 8px;
         }

       .Biodata-line {
         width: 100%;
         height: 10px;
         background-color: #607D8B;
         margin: 8px 0;
         border-radius:3px;
         }

        p {
         margin: 5px 0;    
         font-family: serif;
         line-height: 1.3;
         display: flex; /* Flexbox layout */
         justify-content: space-between; /* Equal spacing between elements */
         align-items: center; /* Align items vertically */
         }

         span {
          width: 70%; /* Same as input width */
          text-align: left; /* Align text to the right */
          font-weight: bold;    
          }

          h1 {
            text-align: center;
            
           }
           
        .section-title {
            background: linear-gradient(135deg, #4CAF50, #0b8457); 
            color: white;
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 5px;       
            justify-content: space-between;
            margin-bottom: 10px;
        }
        
         .section h3{
            margin:15px 0px;
        }  
              
          .row {
            display:flex;
            justify-content: space-between;           
            margin-bottom: 10px;
            margin-right: 10px;
        }
        
          .row div { 
            flex:1;            
            justify-content: space-between;
            margin-right: 20px;            
        }
        
        .profile-pic {
            text-align: center;
            margin-bottom: 10px;
        }
        
        .profile-pic img {
            width: 150px;
            height: 150px;           
            border-radius:50%;
        }
        
        .profile-pic h2{ 
         text-transform: uppercase;
         letter-spacing:2px;                 
         font-weight: bold;
         background: linear-gradient(135deg, white, gold);
         -webkit-background-clip: text; /* For WebKit browsers (Chrome, Safari) */
         -webkit-text-fill-color: transparent; /* Makes text transparent to show the gradient */          
        }   
             
        .card {
            border: 2px solid #ccc;
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 8px;
        }
        
        .card-title {
            background: linear-gradient(135deg, #007bff, #0b8457); 
            color: white;
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 5px;       
            justify-content: space-between;                                                                    
        }
        
         .profile {
            float:left; 
            text-align: center;
            margin-right: 10px ;            
        }
        
        .profile img {
            border-radius: 50%;
            width: 150px;
            height: 150px;
        }
        
         img{
        width:150px;
        Height:150px;
        }
        
        .info {
            margin-bottom: 10px;
        }
        
        .info h3 {                
            background: linear-gradient(135deg, #007bff, #6A1B91);
            color: white;
            padding: 10px;
            border-radius: 5px;
        }
        
        .info p {
            margin: 15px 0px;
        }
        
        header{ 
             min-width:698px;
             display:flex;        
             background: linear-gradient(to bottom, #3cc4c4 0.5%, #7d4dbb 99.5%);
             padding:30px;
             box-shadow: 0 4px 8px rgba(0, 0, 0, 0.5);
             break-after:page;
     
            } 
 
  .highlite {     
     display:flex;       
     text-align:center;
     background-color:yellow;    
     width:802px;          
     padding:40px;                
     margin: 50px  auto; 
     box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);     
     page-break-inside: avoid;
     
    }
 
  footer{
      min-width:698px;
      background: linear-gradient(to bottom, #3cc4c4, #7d4dbb);
      text-align:center;
      padding:30px;
    
 }
 footer-container {
    postion:relative;
    top:20;
    display: flex;
    justify-content: space-around;
    flex-wrap: wrap;
}

.footer-section {
    margin: 10px;
    flex: 1;
    min-width: 200px;
}

.footer-section h3 {
    margin-bottom: 15px;
}

.footer-section ul {
    list-style-type: none;
    padding: 0;
}

.footer-section ul li {
    margin: 10px 0;
}

.footer-section ul li a {
    color: #fff;
    text-decoration: none;
}

.footer-section ul li a:hover {
    text-decoration: underline;
}

.social-icons{
    display: flex;
    justify-content: center;
}

.social-icons a {
    color: #fff;
    font-size: 20px;
    margin: 0 10px;
    text-decoration: none;
}

.social-icons a:hover {
    color: #007BFF;
}

#newsletter-form input[type="email"] {
    padding: 10px;
    margin-right: 5px;
    border: none;
    border-radius: 5px;
}

#newsletter-form button {
    padding: 10px;
    border: none;
    background-color: #007BFF;
    color: white;
    border-radius: 5px;
    cursor: pointer;
}

#newsletter-form button:hover {
    background-color: #0056b3;
}
  .footer-bottom{
      display:flex;
      justify-content:center;
      margin:20px auto;
      
  }      
</style>

<header>
<div class="container">
        <h2>Create free Marriage Biodata for Matrimonial Profile</h2>
        <div class="auth-buttons">
                <button class="login-btn">Login</button>
                <button class="signup-btn">Sign Up</button>
            </div>
        </div>
</header>


<div class="highlite">
<p>To save a PDF, use the Print button. In the PDF page setup, select Page Size: A4 and specify the desired page number. Then download the pages of your choice.
</p>
<p>
PDF को सहेजने के लिए प्रिंट बटन का उपयोग करें। PDF पृष्ठ सेटअप में पृष्ठ आकार: A4 चुनें और इच्छित पृष्ठ संख्या दर्ज करें। फिर अपनी पसंद के पृष्ठ डाउनलोड करें।
</p>
</div>

<div class="Biodata bd_1" id="content">
  <div class="Biodata-title">
     <h1>Biodata</h1>
  </div>
  <div class="Biodata-line"></div>
  <div class="Biodata-personal-details">
     <h3><u>Personal Details: </u></h3>
        <p>Name: <span><?php echo $name; ?></span></p>
        <p>Height: <span><?php echo $height; ?></span></p>
        <p>Colour: <span><?php echo $colure; ?></span></p>
        <p>Cast: <span><?php echo $cast; ?></span></p>
        <p>Date of Birth: <span><?php echo $dob; ?></span></p>
        <p>Education: <span><?php echo $education; ?></span></p>
        <p>University: <span><?php echo $university; ?></span></p>
        <p>Occupation: <span><?php echo $occupation; ?></span></p>
        <p>Income: <span><?php echo $income; ?></span></p>
    </div>

    <div class="Biodata-family-details">
        <h3><u>Family Details:</u></h3>
        <p>Father's Name: <span><?php echo $fname; ?></span></p>
        <p>Father's Occupation: <span><?php echo $fo; ?></span></p>
        <p>Mother's Name: <span><?php echo $mname; ?></span></p>
        <p>Mother's Occupation: <span><?php echo $mo; ?></span></p>
        <p>Brother: <span><?php echo $brother; ?></span></p>
        <p>Sister: <span><?php echo $sister; ?></span></p>
    </div>

    <div class="Biodata-content-details">
        <h3><u>Contact Details:</u></h3>
        <p>Contact: <span><?php echo $phone; ?></span></p>
        <p>Email-id: <span><?php echo $email; ?></span></p>
        <p>Address: <span><?php echo $addresh; ?></span></p>
    </div>
</div>

<div class="btn">
    <button onclick="window.print()">Print Now</button>
    <button onclick="downloadPDF_1()">Download as PDF</button>
</div>

 <div class="Biodata bd_2" id="content_2">
        <h1>Biodata</h1>
        <!-- Profile Picture -->
        <div class="profile-pic">
            <img src="<?php echo $targetFile ; ?>" alt="Profile Picture">
        </div>

        <!-- Personal Information -->
        <div class="section-title">Personal-Information- </div>
        <div class="row">
            <div><strong>Name:</strong> <?php echo $name; ?></div>
            <div><strong>Height:</strong> <?php echo $height;?></div>
        </div>
        
        <div class="row">
            <div><strong>Colure:</strong> <?php echo $colure ;?></div>
            
            <div><strong>Date Of Birth:</strong> <?php echo $dob ;?></div>
        </div>
        
        <div class="row">
            <div><strong>Religion/cast:</strong> <?php echo $cast ;?></div>           
        </div>
        
        <div class="row">
            <div><strong>Education:</strong> <?php echo $education ;?></div>
            <div><strong>University:</strong> <?php echo $university ;?></div>
        </div>
        
        <div class="row">
            <div><strong>Occupation:</strong> <?php echo $occupation ;?></div>
            <div><strong>Income:</strong> <?php echo $income ;?></div>
        </div>

        <!-- Family Details -->
        <div class="section-title">Family-Details- </div>
        <div class="row">
            <div><strong>Father's Name:</strong> Mr.<?php echo $fname ;?></div>
            <div><strong>Occupation:</strong> <?php echo $fo ;?></div>
        </div>
        
        <div class="row">
            <div><strong>Mother's Name:</strong> Mrs. <?php echo $mname ;?></div>
            <div><strong>Occupation:</strong> <?php echo $occupation ;?></div>
        </div>
        
        <div class="row">
            <div><strong>Siblings:</strong> <?php echo $brother." ".$sister ;?></div>
        </div>

    
        <div class="section-title">Contact-Information- </div>
        
        <div class="row">
            <div><strong>Phone:</strong> <?php echo $phone ;?></div>
            <div><strong>Email:</strong> <?php echo $email ;?></div>
        </div>
        
        <div class="row">
            <div><strong>Address:</strong> <?php echo $addresh ;?></div>
        </div>
        
    </div>
    
<div class="btn"> 
 <button Onclick="window.print()">Print Now</button>
 <button onclick="downloadPDF_2()">Download as PDF</button>
 </div>

<div class="Biodata bd_3" id="content_3" >
    <h1>Biodata</h1>    
    <div class="card">
        <div class="card-title">Personal-Information- </div>
        <p><strong>Name:</strong><span>  <?php echo $name;?></span></p>       
        <p><strong>Height:</strong><span> <?php echo $height;?></span></p>
        <p><strong>colure:</strong><span> <?php echo $colure;?></span></p>
        <p><strong>Religion/Cast:</strong> <span> <?php echo $cast;?></span></p>
        <p><strong>Date Of Birth:</strong><span> <?php echo $dob;?></span></p>
        <p><strong>Education </strong><span> <?php echo $education;?></span></p>
        <p><strong>University:</strong> <span><?php echo $university;?></span></p>
        <p><strong>Occupation:</strong> <span><?php echo $occupation;?></span></p>
        <p><strong>Income:</strong><span> <?php echo $income;?></span></p>
               
    </div>

    <div class="card">
        <div class="card-title">Family-Details- </div>
        <p><strong>Father's Name:</strong><span> <?php echo 'Mr.'.$fname;?></span></p>
        <p><strong>Father's Occupation:</strong><span> <?php echo $fo;?></span></p>
        <p><strong>Mother's Name:</strong><span> <?php echo 'Mrs. '.$mname;?></span></p>
        <p><strong>Father's Occupation:</strong> <span> <?php echo $mo;?></span></p>
        <p><strong>Sibling:</strong><span> <?php echo $brother. ','.$sister;?></span></p>
    </div>

    <div class="card">
        <div class="card-title">Contact-Information- </div>
        <p><strong>Email:</strong><span> <?php echo $email;?></span></p>
        <p><strong>Phone:</strong> <span> <?php echo $phone;?></span></p>
        <p><strong>Address</strong><span> <?php echo $addresh;?></span></p>
        
    </div>
    
</div>

<div class="btn"> 
 <button Onclick="window.print()">Print Now</button>
 <button onclick="downloadPDF_3()">Download as PDF</button>
 </div>
 

<div class="Biodata bd_4" id="content_4">
    <h1>BioData</h1>
    <div class="Biodata-line"></div>
   <div class="card">
    <div class="section">
        <h3>Personal-Information-</h3>
        
        <div class="row">
            <div><strong>Name:</strong> <?php echo $name;?></div>
            <div><strong>Height:</strong> <?php echo $height ;?></div>
        </div>
        
         <div class="row">
            <div><strong>Colour: </strong><?php echo $colure ;?></div>
            <div><strong>Religion/Cast:</strong> <?php echo $cast ;?></div>
        </div>
        
         <div class="row">
            <div><strong>Highest Education:</strong><?php echo $education ;?></div>
            <div><strong>University:</strong> <?php echo $university ;?></div>
        </div>
        
         <div class="row">
            <div><strong>Occupation:</strong> <?php echo $occupation ;?></div>
            <div><strong>Income:</strong> <?php echo $income; ?></div>
        </div>
        </div>
    </div>  
       <div class="card">
    <div class="section">
        <h3>Family-Details- </h3>
        
        <div class="row">
            <div><strong>Father's Name:</strong> Mr. <?php echo $fname ;?></div>
            <div><strong>Father's Occupation:</strong> <?php echo $fo ;?></div>
        </div>  
          
        <div class="row">
        <div><strong>Mother's Name:</strong> Mrs. <?php echo $mname ;?></div>
        <div><strong>Mother's Occupation:</strong> <?php echo $mo; ?></div>
         </div> 
             
         <div class="row">
        <div><strong>Sibling: </strong><?php echo $brother .", ".$sister;?></div>            
         </div>              
         </div> 
            </div>  
             <div class="card">      
    <div class="section">
        <h3>Contec-details-</h3>
        
        <div class="row">
            <div><strong>Mobile No:</strong> <?php echo $phone; ?></div>
            <div><strong>Email_id:</strong> <?php echo $email; ?></div>
        </div>
        
        <div class="row">
            <div><strong>Pesent Address:</strong> <?php echo $addresh ;?></div>
            <div><strong>Permanente Address:</strong> <?php echo $addresh ;?></div>
        </div>
        </div>
        </div>     
   </div> 

<div class="btn"> 
 <button Onclick="window.print()">Print Now</button>
 <button onclick="downloadPDF_4()">Download as PDF</button>
 </div>


<div class="Biodata bd_5" id="content_5">
    <h1>Biodata</h1>
    <div class="profile-pic">
            <img src="<?php echo $targetFile ; ?>" alt="Profile Picture">
            <h2><?php echo $name;?></h2>
        </div>


    <div class="info">
        <h3>Personal-Information-</h3>
               
       <p> <strong>Height:</strong><span> <?php echo $height;?></span></p>
       <p> <strong>Colour:</strong><span> <?php echo $colure;?></span></p>
        <p><strong>Religion/Cast:</strong><span> <?php echo $cast;?></span></p>
       <p> <strong>Date Of Birth:</strong><span> <?php echo $dob;?></span></p>
       <p> <strong>Higest Education:</strong> <span><?php echo $education;?></span></p>
      <p>  <strong>Univercity:</strong> <span><?php echo $university;?></span></p>
       <p> <strong>Occupation:</strong> <span><?php echo $occupation;?></span></p>
        <p><strong>Income:</strong><span> <?php echo $income;?></span></p>
               
    </div>

    <div class="info">
        <h3>Family-Details-</h3>
       <p> <strong>Father's Name:</strong><span> <?php echo 'Mr. '.$fname;?></span></p>
       <p> <strong>Father's Occupation :</strong> <span> <?php echo $fo;?></span></p>
      <p>  <strong>Mother's Name:</strong><span>  <?php echo 'Mrs '.$mname;?></span></p>
        <p><strong>Mother's Occupation:</strong><span> <?php echo $mo;?></span></p>
       <p> <strong>Sibling:</strong><span> <?php echo $brother.', '.$sister;?></span></p>
    </div>

    <div class="info">
        <h3>Contact-Information-</h3>
      <p>  <strong>Email:</strong> <span> <?php echo $email;?></span></p>
       <p> <strong>Phone:</strong> <span> <?php echo $phone;?></span></p>
        <p><strong>Address:</strong><span> <?php echo $addresh;?></span></p>
    </div>
</div>

<div class="btn"> 
 <button Onclick="window.print()">Print Now</button>
 <button onclick="downloadPDF_5()">Download as PDF</button>
 </div>
 

<div class="Biodata bd_6" id="content_6">
        <h1>Biodata</h1>
        <div class="Biodata-line"></div>

        <div class="section">
            <h3><i><u>Personal-Information-</u></i></h3>
            
      <p><div class="row"><span>Name:</span> <?php echo $name;?></div></p>
      <p><div class="row"><span>Height:</span> <?php echo $height ;?></div></p>
      <p><div class="row"><span>Colour:</span> <?php echo $colure ;?></div> </p>      
      <p><div class="row"><span>Religion/cast:</span><?php echo $cast ;?></div>  </p>  
      <p><div class="row"><span>Date of Birth:</span><?php echo $dob ;?></div></p>      
      <p><div class="row"><span>Education:</span><?php echo $education ;?></div>  </p>     
      <p><div class="row"><span>Univercity:</span><?php echo $university ;?></div></p>
      <p><div class="row"><span> Occupation:</span><?php echo $occupation ;?></div></p>
      <p><div class="row"><span>Income:</span><?php echo $income ;?></div></p>
</div>

        <div class="section">
            <h3><i><u>Family-Details-</u></i></h3>
            
            <p><div class="row"><span>Father's Name:</span> Mr. <?php echo $fname ;?></div></p>
            <p><div class="row"><span>Father's Occupation:</span> <?php echo $fo ;?></div></p>
            <p><div class="row"><span>Mother's Name:</span> Mrs. <?php echo $mname ;?></div></p>
            <p><div class="row"><span>Father's Occupation:</span> <?php echo $mo ;?></div> </p>
            <p><div class="row"><span> Sibling:</span><?php echo $brother.", ".$sister; ?></div></p>
        </div>

        <div class="section">
            <h3><i><u>Contact-Information-</u></i></h3>
           <p> <div class="row"><span>Phone:</span> <?php echo $phone ;?></div></p>
           <p> <div class="row"><span>Email:</span> <?php echo $email ;?></div></p>
        </div>
        <div class="row"><span>Address:</span> <?php echo $addresh ;?></div>
        </div>
        
    </div>   

<div class="btn"> 
 <button Onclick="window.print()">Print Now</button>
 <button onclick="downloadPDF_6()">Download as PDF</button> 
 </div>
 
 <footer>
   <div class="footer-container">
        <div class="footer-section">
            <h3>Quick Links</h3>
            <ul>
                <li><a href="#jobs">Jobs</a></li>
                <li><a href="#about">About Us</a></li>
                <li><a href="#contact">Contact Us</a></li>
                <li><a href="#faq">FAQ</a></li>
            </ul>
        </div>

        <div class="footer-section">
            <h3>Contact Us</h3>
            <ul>
                <li>Email: <a href="mailto:skkhalispur@gmail.com">skkhalispur@gmail.com</a></li>
                <li>Phone:+91 7499632454</li>
                <li>Address:Khalispur Mirzamurad Varanasi Uttar Pradesh India 221307</li>
            </ul>
        </div>

        <div class="footer-section">
            <h3>Newsletter</h3>
            <form id="newsletter-form">
                <input type="email" id="newsletter-email" placeholder="Your Email">
                <button type="submit">Subscribe</button>
            </form>
        </div>

        <div class="footer-section">
            <h3>Follow Us</h3>
            <div class="social-icons">
                <a href="#"><i class="fab fa-facebook-f">facebook</i></a>
                <a href="#"><i class="fab fa-twitter">twitter</i></a>
                <a href="#"><i class="fab fa-linkedin-in">linkedin</i></a>
                <a href="#"><i class="fab fa-instagram">instagram</i></a>
            </div>
       <div class="footer-bottom">
        <p>&copy; 2024 JobSite. All rights reserved.</p>
    </div>         
        </div>
    
    
    </footer>
     
<script>
    async function downloadPDF_3() {
        const { jsPDF } = window.jspdf;
        const content = document.getElementById("content_3");

        // Adjust canvas size to match A4 aspect ratio
        const canvas = await html2canvas(content, {
            scale: 3,                  // Higher scale for better quality
            useCORS: true,             // Enable cross-origin images
            scrollX: -window.scrollX,  // Adjust scroll positions
            scrollY: -window.scrollY
        });

        // Calculate dimensions for A4 format
        const imgWidth = 194;            // Width in mm for A4 with padding
        const imgHeight = (canvas.height * imgWidth) / canvas.width;

        const pdf = new jsPDF("p", "mm", "a4");
        
        // Add image to PDF with calculated dimensions
        pdf.addImage(canvas.toDataURL("image/png"), "PNG", 10, 10, imgWidth, imgHeight); // Add margins if needed

        pdf.save("myfile-a4.pdf");
    }  
    
</script>
</body>
</html>



