<style type="text/css">
    .calendar{
        font:arial; font-size: 12px;
    }
    table .calendar{
        /*margin: auto; border-collapse: collapse;*/
        border-spacing: 10px;
        border-collapse: separate;
    }
    .calendar td {
        width: 70px; height: 70px;
        overflow: hidden; 
        text-align: center;
        vertical-align: center;
        background-color: rgba(0,0,123,.2);

        box-shadow: 1px 10px 10px #888888;
        border-radius: 4px;

    }
    .calendar .days td:hover{
        background-color: #1d262e;
        color:#eee;
        box-shadow: 1px 1px 10px #888888 inset;
    }

    .calendar .highlight{
        color:blue;
        text-shadow:  2px 2px 2px #888888;	
        border-radius: 20px;
        font-size: 60px;
    }

    .calendar p{
        background-color:#27AE60; /*  rgba(255,255,255,.4);*/
        padding: 2px;
        margin:3px;

        box-shadow: 2px 2px 2px #888888;
        border-radius: 4px;
    }
    
    .calendar li{
        decoration:none;
        background-color: rgba(255,255,255,.4);
        padding: 2px;

        box-shadow: 2px 2px 2px #888888;
        border-radius: 4px;
    }
    
    .calendar .day_cont{
        height: 70px;
        overflow:auto;

    }

    .day_cont::-webkit-scrollbar{
        width:3px;
        background-color: #CDCDCD;

    }
    .day_cont::-webkit-scrollbar-track {
        -webkit-box-show: inset 0 0 2px rgba(0,0,0,0.3);
        border-radius: 3px;
        background-color: #ededed;
    }
    .day_cont::-webkit-scrollbar-thumb {
        border-radius: 3px;
        -webkit-box-show: inset 0 0 2px rgba(0,0,0,0.5);
        background-color: #5985A8;
    } 

    .oday{
        padding:2px;
        font-size: 30px;
    }

    #cal_data p{
        background-color:#5985A8;
    }
    
    .calendar th{
        font-size:40px;
        font-stretch:bold;
        height: 40px;
        text-align: center;
    }
    .tr_week{
        font-size:16px;
    }
    .tr_week td{
        height:30px;
        background-color:#1d262e;
        color:#fff;
    }
    .list {
     list-style:disc outside none;
     display:list-item; 
     }

</style>
<div class="sidebar">
    <ul>
        <li><a href="home.php?m=home"><img alt="" src="<?php echo base_url(); ?>images/dashboard24x24.png" title="Dashboard"></a></li>
        <li><a href="home.php?m=im_search"><img alt="" src="<?php echo base_url(); ?>images/search.png" title="Search"></a></li>		

    </ul>
</div>

<div class="main-area">	
    <div class="table-content">
        <div class="headerbar">
            <div style="padding:1px;">
                <h4>IN-LINE IN-HOUSE INSPECTION UPDATE FORM</h4>
            </div>
        </div>		
        <div class="row-fluid">
            <div class="col-md-7">
                <?php echo $calendar; ?>
            </div>
            <div class="col-md-5" id="cal_data">

            </div>

        </div>
    </div>
</div>

