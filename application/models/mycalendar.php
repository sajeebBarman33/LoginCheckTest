<?php

class MyCalendar extends CI_Model {

    var $conf;

    function __construct() {
        $this->load->database();

        $this->conf = array(
            'show_next_prev' => true,
            'next_prev_url' => base_url() . 'inspection/inhouse/insp_calendar',
            'start_day' => 'saturday',
            'month_type' => 'long',
            'day_type' => 'sort'
        );

        $this->conf['template'] = '

   {table_open}<table border="0" cellpadding="0" cellspacing="0" class="calendar">{/table_open}

   {heading_row_start}<tr>{/heading_row_start}

   {heading_previous_cell}<th><a href="{previous_url}"><i class="fa fa-arrow-circle-left" aria-hidden="true"></i></a></th>{/heading_previous_cell}
   {heading_title_cell}<th colspan="{colspan}">{heading}</th>{/heading_title_cell}
   {heading_next_cell}<th><a href="{next_url}"><i class="fa fa-arrow-circle-right" aria-hidden="true"></i></a></th>{/heading_next_cell}

   {heading_row_end}</tr>{/heading_row_end}

   {week_row_start}<tr class="tr_week">{/week_row_start}
   {week_day_cell}<td calss="tr_week_day">{week_day}</td>{/week_day_cell}
   {week_row_end}</tr>{/week_row_end}

   {cal_row_start}<tr class="days">{/cal_row_start}
   {cal_cell_start}<td calss="day">{/cal_cell_start}

   {cal_cell_content}<div class="day_cont">
   
	   <div class="day_num"><span class="label label-success">{day}</span></div>
	   <div class="day_content">{content}</div>
	   </div>
   {/cal_cell_content}
   {cal_cell_content_today}
   <div class="day_cont">
		<div class="day_num highligh"><span class="label label-success">{day}</span></div>
   		<div class="day_content">{content}</div>
   		</div>
   {/cal_cell_content_today}

   {cal_cell_no_content}
   <div class="day_num oday">{day}</div>
   {/cal_cell_no_content}
   {cal_cell_no_content_today}
   <div class="highlight oday">{day}</div>
   {/cal_cell_no_content_today}

   {cal_cell_blank}<div class="blank">&nbsp;</div>{/cal_cell_blank}

   {cal_cell_end}</td>{/cal_cell_end}
   {cal_row_end}</tr>{/cal_row_end}

   {table_close}</table>{/table_close}
';
    }

    function get_calendar_data($year, $month) {

        $query = $this->db->select('date,data')->from('tbl_ins_calendar')
                        ->like('date', "$year-$month", 'after')->get();

        $cal_data = array();

        foreach ($query->result() as $row) {
            if (isset($cal_data[intval(substr($row->date, 8, 2))])) {
                $val = '<p class="list">' . $row->data . "</p>";
                $cal_data[intval(substr($row->date, 8, 2))] = $cal_data[intval(substr($row->date, 8, 2))] . $val;
            } else {
                $cal_data[intval(substr($row->date, 8, 2))] = '<p class="list">' . $row->data . '</p>';
            }
        }

        return $cal_data;
    }

    function generate_cal($year, $month) {

        $cal_data = $this->get_calendar_data($year, $month);
        $this->load->library('calendar', $this->conf);
        return $this->calendar->generate($year, $month, $cal_data);
    }

}
