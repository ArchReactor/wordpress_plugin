<?php
class ArchReactorUtils {
    public static function renderTable($values, $template, $header, $css_id, $css_class='') {
        $header_html = "";
        $tbody_html  = "";
        if($header){
            foreach ($header as $key => $value) {
                $header_html .= "<th>{$value}</th>";
            }
        }
        foreach ($values as $record) {
            $row_html = "";
            if ($template) {
                // use template
                $row_html = preg_replace_callback('/\{\$([^{}]+)\}/m', function ($matches) use ($record) {
                    return htmlentities($record[$matches[1]]);
                }, $template);
            } else {
                foreach ($record as $key => $value) {
                    if($key === 'title') {
                        $row_html .= "<th>" . $value . "</th>";	
                    } else {
                        $row_html .= "<td>" . $value . "</td>";
                    }
                }
            }

            $tbody_html .= "<tr>$row_html</tr>";
        }
        $html = "<table id='$css_id' class='ux-cv-listing $css_class'><thead>$header_html</thead><tbody>$tbody_html</tbody></table>";

        return $html;
    }

    public static function formatMinutesToHoursMinutes($minutes) {
        $hours = intdiv($minutes, 60);
        $remaining_minutes = $minutes % 60;

        // Format as hh:mm with leading zeros
        return sprintf('%02d:%02d', $hours, $remaining_minutes);
    }

    public static function dateMonthDifference($startDate, $endDate) {

        $yearsDiff = (int)$endDate->format('Y') - (int)$startDate->format('Y');
        $monthsDiff = (int)$endDate->format('m') - (int)$startDate->format('m');

        return ($yearsDiff * 12) + $monthsDiff;
    }

    public static function membershipTypeSimplify($membership_type_id, $other)
    {
        if ($membership_type_id === 1 || $membership_type_id === 4) { //full or family membership
            return "Full";
        } else if ($membership_type_id === 2 || $membership_type_id === 5) { //supporting or supporting family membership
            return "Supporting";
        } else if ($membership_type_id === 3) { //assisted 
            return "Assisted";
        } else if ($membership_type_id === 6) { //household 
            return "Household";
        } else {
            return $other;
        }
    }

}