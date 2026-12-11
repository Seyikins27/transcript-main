<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet">
    <title>Babcock University Transcript Portal</title>
</head>
<body style="font-family:'Inter','sans-serif';">
    <table width="100%" border="0" cellspacing="0" cellpadding="0">
        <tr>
            <td align="center" style="padding: 15px;">
                <table class="content" width="600" border="0" cellspacing="0" cellpadding="0" style="border-collapse: collapse; border: 1px solid #cccccc;">
                    <!-- Header -->
                    <tr>
                        <td class="header" style="background-color: #ffffff; padding: 40px; text-align: center; color: #004282; font-size: 24px;">
                            <img src="{{ asset('assets/images/logo.png') }}" height="70" width="200" alt="" class=""> <hr>
                            <h3 class="">Babcock University Transcript portal</h3>
                        </td>
                    </tr>
                    <!-- Body -->
                    <tr>
                      <td class="body" style="padding: 40px; text-align: left; font-size: 16px; line-height: 1.6;">
                        <span> Dear @if(!empty($candidate)) {{ $candidate }}, @endif</span> <br>
                        <p style="text-align:center;font-weight:600;">
                            PROVISIONAL ADMISSION INTO JOINT UNIVERSITIES PRELIMINARY EXAMINATIONS BOARD (JUPEB) FOUNDATION PROGRAMME FOR THE @if(!empty($session)) {{ $session }} @endif ACADEMIC SESSION
                        </p>
                        <p style="text-align:justify;">
                            As a result of your recent application and performance in our recent admission screening exercise,
                            I am pleased to inform you that you have been offered Provisional Admission into the
                            JUPEB Programme of Babcock University in @if(!empty($approved_program)){{ $approved_program }} @endif.
                        </p>
                          Please find the link to the admission letter below. <br>
                          <a href="{{ asset('public/storage/admission/'.$applicantionID.'.pdf') }}" class="">Admission Letter</a>
                      </td>
                    </tr>
                    <tr>
                        <td class="body" style="padding: 40px; text-align: left; font-size: 16px; line-height: 1.6;">
                            <p class="">Congratulations!</p>
                            <p> Babcock... The Future is <span style="color:#a6752a;font-wight:">Bright</span>. </p>
                        </td>
                    </tr>
                   <!-- Footer -->
                    <tr>
                        <td class="footer" style="background-color: #004282; padding: 40px; text-align: center; color: white; font-size: 14px;">
                            © {{ date('Y') }} Babcock University Transcript Portal. All Rights Reserved.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
  </body>
<style>



    .steps{

        /* WebKit */
        -webkit-appearance: steps_border !important;
        /* Mozilla */
        -moz-appearance: steps_border;

        /* Opera */
        -o-appearance: steps_border;

        /* Internet Explorer */
        -ms-appearance: steps_border;

       appearance: steps_border;
        background:#004282;
        border-radius:50%;
        height:30px;
        width:30px;
        position:absolute;
        font-size:20px;
        margin-top:4%;
        margin-left:-1%;
        text-align:center;
        color:white;
    }
    @media screen and (max-width: 600px) {
      .content {
          width: 100% !important;
          display: block !important;
          padding: 10px !important;
      }
      .header, .body, .footer {
          padding: 20px !important;
      }
      .steps{
        margin-top:35%;
        margin-left:-4%;
      }
    }
  </style>
</html>
