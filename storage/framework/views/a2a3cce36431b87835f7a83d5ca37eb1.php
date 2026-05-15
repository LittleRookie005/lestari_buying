<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <title>PI - <?php echo e($Header->SW); ?></title>
        <style>
            body {
                font-family: 'Segoe UI', Tahoma, sans-serif;
                font-size: 12px;
                color: #2b2b2b;
                margin: 0;
            }

            .container {
                width: 100%;
                padding: 0;
                box-sizing: border-box;
            }

            /* HEADER */
            .header {
                display: table;
                width: 100%;
                border-bottom: 2px solid #444;
            }

            .header > div {
                display: table-cell;
                vertical-align: top;
            }


            .company {
                font-size: 18px;
                font-weight: bold;
            }

            .doc-title {
                text-align: right;
            }

            .doc-title h2 {
                margin: 0;
                letter-spacing: 1px;
            }

            .doc-title small {
                color: #777;
            }

            /* INFO GRID */
            .info-grid {
                margin-top: 15px;
                display: flex;
                justify-content: space-between;
            }

            .info-box {
                width: 48%;
                border: 1px solid #ddd;
                padding: 10px;
                border-radius: 6px;
            }

            .info-box table {
                width: 100%;
            }

            .info-box td {
                padding: 4px;
            }

            .label {
                color: #666;
                width: 120px;
            }

            /* TABLE */
            .table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 20px;
            }

            .table th {
                background: #7267f0;
                color: white;
                padding: 8px;
                font-weight: 500;
            }

            .table td {
                border-bottom: 1px solid #ddd;
                padding: 8px;
            }

            .table tr:nth-child(even) {
                background: #f9f9ff;
            }

            .text-left {
                text-align: left;
            }

            .text-center {
                text-align: center;
            }

            img {
                max-width: 120px;
                border-radius: 4px;
            }

            /* FOOTER */
            .footer {
                margin-top: 40px;
                display: flex;
                justify-content: center; /* ⬅️ ini kunci biar ke tengah */
                gap: 80px; /* jarak antar tanda tangan */
            }

            .sign-box {
                width: 200px; /* fix width biar rapi */
                text-align: center;
            }

            .sign-line {
                margin-top: 60px;
                border-top: 1px solid #333;
                padding-top: 5px;
            }
        </style>
    </head>
    <body onload="window.print()">
        <div class="container">
            <!-- HEADER -->
            <div class="header">
                <div>
                    <div class="company">PT. Lestari Mulia Sentosa</div>
                    <small>Purchasing Department</small>
                </div>
                <div class="doc-title">
                    <h2>Purchase Information</h2>
                    <small>RFI ID: <?php echo e($Header->Code); ?></small>
                </div>
            </div>
            <!-- INFO -->
            <div class="info-grid">
                <div class="info-box">
                    <table>
                        <tr>
                            <td class="label">Date</td>
                            <td>: <?php echo e($Header->TransDate); ?></td>
                        </tr>
                        <tr>
                            <td class="label">Requested By</td>
                            <td>: <?php echo e($Header->UserName); ?></td>
                        </tr>
                    </table>
                </div>
                <div class="info-box">
                    <table>
                        <tr>
                            <td class="label">Remarks</td>
                            <td>: <?php echo e($Header->Remarks); ?></td>
                        </tr>
                    </table>
                </div>
            </div>
            <!-- ITEM TABLE -->
            <table class="table">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="25%">Product</th>
                        <th width="15%">Photo</th>
                        <th width="10%">Qty</th>
                        <th width="10%">UOM</th>
                        <th width="35%">Note</th>
                    </tr>
                </thead>
                <tbody> 
                    <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
                    <tr>
                        <td class="text-center"><?php echo e($loop->iteration); ?></td>
                        <td class="text-left"><?php echo e($item->Product); ?></td>
                        <td class="text-center">
                            <img src="<?php echo e(asset('/upload/PurchaseInquiry/Photo/' . $item->Photo)); ?>">
                        </td>
                        <td class="text-center"><?php echo e($item->Qty); ?></td>
                        <td class="text-center"><?php echo e($item->UOM); ?></td>
                        <td class="text-left"><?php echo e($item->Note); ?></td>
                    </tr> 
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?> 
                </tbody>
            </table>
            <!-- SIGNATURE -->
            <div class="footer">
                <div class="sign-box"> Prepared By <div class="sign-line"><?php echo e($Header->UserName); ?></div>
                </div>
                
                <div class="sign-box"> Approved By <div class="sign-line"></div>
                </div>
            </div>
        </div>
    </body>

</html><?php /**PATH /var/www/lestari_buying/resources/views/Buying/PurchaseInquiry/print.blade.php ENDPATH**/ ?>