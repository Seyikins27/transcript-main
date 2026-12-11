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
                        <span> Dear @if(!empty($agent_name)) {{ $agent_name }}, @endif</span> <br>
                        <p style="text-align:center;font-weight:600;">
                             ADD DELIVERY PRICE FOR THE REQUIRED COUNTRY OR STATE.
                        </p>
                        <p style="text-align:justify;">
                            A requester used your courier services but the delivery price for the selected destination has not been specified, <br>
                            So you are required to add the delivery price for @if(!empty($destination_country)) <span style="font-weight:700;font-size:18px;">{{ $destination_country }}</span>  @endif @if(!empty($destination_state)) and <span style="font-weight:700;font-size:18px;"> {{ $destination_state }} </span> @endif as soon as possible. <br>
                            Immediate responses will be appreciated thank you.

                        </p>
                           Click the button below to continue.<br>
                      </td>
                    </tr>
                    <tr>
                        <td style="padding: 0px 40px 0px 40px; text-align: center;">
                            <!-- CTA Button -->
                            <table cellspacing="0" cellpadding="0" style="margin: auto;">
                                <tr>
                                    <td align="center" style="background-color: #004282; padding: 10px 20px; border-radius: 5px;">
                                        <a href="{{ url('/couriers/courier-prices') }}" target="_blank" style="color: #ffffff; text-decoration: none; font-weight: bold;"> Click Here </a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td class="body" style="padding: 40px; text-align: left; font-size: 16px; line-height: 1.6;">
                            <p> Babcock Software <span style="color:#a6752a;font-wight:">Team</span>. </p>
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
