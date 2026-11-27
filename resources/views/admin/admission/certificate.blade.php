<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Certificate of Achievement</title>
  <style>
    @import url('https://googleapis.com');
    body {
      background-color: #f0f2f5;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      margin: 0;
      font-family: 'Open Sans', sans-serif;
    }
    /* Main Certificate Container (A4 Landscape ratio) */
    .certificate {
      position: relative;
      width: 900px;
      height: 636px;
      background-color: #fffdf9;
      padding: 40px;
      box-sizing: border-box;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
      overflow: hidden;
      /* Subtle repeating guilloche-style dot grid watermark */
      background-image: radial-gradient(#d4af37 0.75px, transparent 0.75px);
      background-size: 20px 20px;
    }
    /* Decorative Double Border */
    .border-frame {
      position: relative;
      width: 100%;
      height: 100%;
      border: 4px solid #1e3a5f;
      outline: 2px solid #d4af37;
      outline-offset: -10px;
      padding: 40px;
      box-sizing: border-box;
      display: flex;
flex-direction: column;
      justify-content: space-between;
      text-align: center;
      background: rgba(255, 253, 249, 0.92); /* Softens the background pattern */
      z-index: 1;
    }
    /* Center Text/Logo Watermark */
    .certificate::before {
      content: "OFFICIAL VERIFIED";
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%) rotate(-30deg);
      font-family: 'Cinzel', serif;
      font-size: 72px;
      font-weight: 700;
      color: rgba(212, 175, 55, 0.14); /* Low opacity gold */
      letter-spacing: 8px;
      white-space: nowrap;
      pointer-events: none; /* Allows selecting text underneath */
      user-select: none;
      z-index: 2;
    }
    /* Typography & Layout */
    .header h1 {
      font-family: 'Cinzel', serif;
      font-size: 42px;
      color: #1e3a5f;
      margin: 0;
      letter-spacing: 3px;
    }
    .header p {
      font-size: 16px;
      color: #b5892e;
      text-transform: uppercase;
      letter-spacing: 4px;
      margin: 5px 0 0;
      font-weight: 600;
    }
    .recipient-section p {
      font-size: 16px;
      color: #555;
    }
      margin: 10px 0;
    .recipient-name {
      font-family: 'Cinzel', serif;
      font-size: 38px;
      color: #1e3a5f;
      border-bottom: 2px solid #d4af37;
      display: inline-block;
      padding: 0 30px 5px;
      margin: 10px 0;
    }
    .course-title {
      font-weight: 600;
      color: #1e3a5f;
      font-size: 20px;
    }
    .footer {
      display: flex;
      justify-content: space-between;
      align-items: flex-end;
      padding: 0 40px;
    }
    .signature-block {
      width: 200px;
      border-top: 1px solid #333;
      padding-top: 8px;
      font-size: 14px;
      color: #333;
    }
    .seal {
      width: 80px;
      height: 80px;
      border-radius: 50%;
      background: radial-gradient(circle, #f3d06b, #b5892e);
      color: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Cinzel', serif;
      font-weight: bold;
    }
      font-size: 12px;
      box-shadow: 0 0 0 4px #fffdf9, 0 0 0 6px #d4af37;
    /* Print optimization */
    @media print {
      body { background: none; }
      .certificate {
        box-shadow: none;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
      }
    }
  </style>
</head>
<body>
  <div class="certificate">
    <div class="border-frame">
      <div class="header">
        <h1>Certificate</h1>
        <p>of Completion</p>
      </div>
      <div class="recipient-section">
        <p>This is to proudly certify that</p>
        <div class="recipient-name">{{$data->name_english}}</div>
        <p>has successfully completed all requirements for</p>
        <div class="course-title">Poraikhali Madrasah School</div>
      </div>
      <div class="footer">
        <div class="signature-block">
          <strong>{{date('d-m-y')}}</strong><br>
          Date Issued
        </div>
        <div class="seal">VERIFIED</div>
        <div class="signature-block">
          <strong></strong><br>
          Program Director
        </div>
      </div>
    </div>
  </div>
</body>
</html>