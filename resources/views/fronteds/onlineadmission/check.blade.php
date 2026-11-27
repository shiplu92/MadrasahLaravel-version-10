<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Student payment Details</title>



<link rel="stylesheet" href="{{asset('public/shiplu')}}/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
<style>  
/*
  Common invoice styles. These styles will work in a browser or using the HTML
  to PDF anvil endpoint.
*/   

body {
  font-size: 16px;
}

table {
  width: 100%;
  border-collapse: collapse;
}

table tr td {
  padding: 0;
}

table tr td:last-child {
  text-align: right;
}

.bold {
  font-weight: bold;
}

.right {
  text-align: right;
}

.large {
  font-size: 1.75em;
}

.total {
  font-weight: bold;
  color: #fb7578;
}

.logo-container {
  margin: 20px 0 70px 0;
}

.invoice-info-container {
  font-size: 0.875em;
}
.invoice-info-container td {
  padding: 4px 0;
}

.client-name {
  font-size: 1.5em;
  vertical-align: top;
}

.line-items-container {
  margin: 70px 0;
  font-size: 0.875em;
}

.line-items-container th {
  text-align: left;
  color: #999;
  border-bottom: 2px solid #ddd;
  padding: 10px 0 15px 0;
  font-size: 0.75em;
  text-transform: uppercase;
}

.line-items-container th:last-child {
  text-align: right;
}

.line-items-container td {
  padding: 15px 0;
}

.line-items-container tbody tr:first-child td {
  padding-top: 25px;
}

.line-items-container.has-bottom-border tbody tr:last-child td {
  padding-bottom: 25px;
  border-bottom: 2px solid #ddd;
}

.line-items-container.has-bottom-border {
  margin-bottom: 0;
}

.line-items-container th.heading-quantity {
  width: 50px;
}
.line-items-container th.heading-price {
  text-align: right;
  width: 100px;
}
.line-items-container th.heading-subtotal {
  width: 100px;
}

.payment-info {
  width: 38%;
  font-size: 0.75em;
  line-height: 1.5;
}

.footer {
  margin-top: 100px;
}

.footer-thanks {
  font-size: 1.125em;
}

.footer-thanks img {
  display: inline-block;
  position: relative;
  top: 1px;
  width: 16px;
  margin-right: 4px;
}

.footer-info {
  float: right;
  margin-top: 5px;
  font-size: 0.75em;
  color: #ccc;
}

.footer-info span {
  padding: 0 5px;
  color: black;
}

.footer-info span:last-child {
  padding-right: 0;
}

.page-container {
  display: none;
}

/*
  The styles here for use when generating a PDF invoice with the HTML code.

  * Set up a repeating page counter
  * Place the .footer-info in the last page's footer
*/

.footer {
  margin-top: 30px;
}

.footer-info {
  float: none;
  position: running(footer);
  margin-top: -25px;
}

.page-container {
  display: block;
  position: running(pageContainer);
  margin-top: -25px;
  font-size: 12px;
  text-align: right;
  color: #999;
}

.page-container .page::after {
  content: counter(page);
}

.page-container .pages::after {
  content: counter(pages);
}


@page {
  @bottom-right {
    content: element(pageContainer);
  }
  @bottom-left {
    content: element(footer);
  }
}
</style>

<script type="text/javascript">
  


// Generate a PDF from the HTML code in this repo.
//
// Usage:
// ANVIL_API_TOKEN=<YOURKEY> node ./generate-pdf.js && open ./generate-plain-html.output.pdf

const fs = require('fs')
const path = require('path')
const Anvil = require('@anvilco/anvil').default

const apiKey = process.env.ANVIL_API_TOKEN

function buildHTMLToPDFPayload () {
  const html = fs.readFileSync('./invoice.html').toString()
  const css =
    fs.readFileSync('./invoice.css').toString() +
    fs.readFileSync('./invoice-pdf.css').toString()
  return {
    type: 'html',
    title: 'HTML Invoice',
    data: {
      html,
      css,
    },
    page: {
      marginLeft: '60px',
      marginRight: '60px',
    },
  }
}

async function main () {
  const client = new Anvil({
    apiKey,
  })

  const exampleData = buildHTMLToPDFPayload()
  const { statusCode, data, errors } = await client.generatePDF(exampleData)

  if (statusCode === 200) {
    const scriptDir = __dirname
    const outputFilePath = path.join(scriptDir, 'generate-plain-html.output.pdf')
    fs.writeFileSync(outputFilePath, data, { encoding: null })
  } else {
    console.log(statusCode, JSON.stringify(errors || data, null, 2))
  }
}

main()
  .then(() => {
    process.exit(0)
  })
  .catch((err) => {
    console.log(err.stack || err.message)
    process.exit(1)
  })







</script>


</head>
<body>
<div class="page-container">
  Page
  <span class="page"></span>
  of
  <span class="pages"></span>
</div>

<div class="text-center">

  <img src="public/logo.png"  style="display:flex;text-align: center;justify-content: center;justify-items: center; height: 160px;float: right;">


<img src="{{asset('public/studentphoto/'.$checked['0']['details']['txtPhoto'])}}"  style="display:flex;text-align: center;justify-content: center;justify-items: center;

border-radius: 2px;border: solid 1px darkred;


 height: 90px;">








  <h1>Poraikhali madrasah school</h1>
  
 
   
</div>

<table class="invoice-info-container">
  <tr>

    <td rowspan="2" class="client-name">Student_name:
     {{$checked['0']->student_Name}}
    </td>
    <td>
    online admission Student payment memu
    </td>
  </tr>
  <tr>
    <td>
     poraikhali
    </td>
  </tr>
  <tr>
    <td>
      Invoice Date: <strong>{{$checked['0']->date}}</strong>
    </td>
    <td>
      9226 streat
    </td>
  </tr>
  <tr>
    <td>
      Application No: <strong> {{$checked['0']->Applications_id}}</strong>
    </td>
    <td>
      student_id no:{{$checked['0']->student_id}}
    </td>
  </tr>
</table>


<table class="line-items-container">
  <thead>
    <tr>
      <th class="heading-quantity" style="color:black;" >Admission </th>
     
      <th class="heading-description"colspan="1"style="color:black;">Free</th>
      <th class="heading-price"style="color:black;">recieve </th>
      <th class="heading-subtotal"style="color:black;">Amount</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td style="color:black;">1</td>
      <td style="color:black;"> Admission Free</td>
      <td class="large">
@if($checked['0']->status==1)

<p class="text-danger" style="color:red;">recieved</p>
@endif

      </td>
      <td class="bold">{{$checked['0']->Amount}}</td>
    </tr>
  
 
  </tbody>
</table>


<table class="line-items-container has-bottom-border">
  <thead>
    <tr>
      <th style="color:black;">Payment Info</th>
      <th style="color:black;">Due By</th>
      <th style="color:black;">Total Due</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td class="payment-info" style="color:black;">
        <div style="color:black;">
         <h9> payment No:</h9> <strong>{{$checked['0']->Applications_id}}</strong>
        </div>
        <div style="color:black;">
         <h9>Student name:</h9> <strong> {{$checked['0']->student_Name}}</strong>
        </div>
      </td>
      <td class="large">{{date('d-m-y')}}</td>
      <td class="large total">{{$checked['0']->Amount}}</td>
    </tr>
  </tbody>
</table>

<div class="footer">
  <div class="footer-info"style="color:black;">
    <span>shiplukhandakar91@gmail.com</span> |
    <span>01314453184</span> |
  
  </div>
  <div class="footer-thanks">
    
    <span>Thank you!</span>
  </div>
</div>
<br>
<br>
<div class="col-md-12">
  <table border="0" width="100%">
    <tr>
      <td style="width:30%"></td>
      <td style="width:30%"></td>
      <td style="width:40%; text-align: center;">
      <hr style="border:solid 1px;width: 60%; color: #000; margin-bottom: 0px;">
      <p style="text-align: center;">Principal/Headmaster</p>
      </td>
    </tr>
    

  </table>
  

</div>

</body>
</html>