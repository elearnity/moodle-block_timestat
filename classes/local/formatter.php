<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

declare(strict_types=1);

namespace block_timestat\local;

/**
 * Formatting helpers for Timestat.
 *
 * @package    block_timestat
 * @copyright  2026
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class formatter {

    /**
     * Format a duration in seconds as hh:mm:ss.
     *
     * Suitable as a Report builder column callback.
     *
     * @param int|float|string|null $seconds
     * @return string
     */
    public static function hours_minutes_seconds($seconds): string {
        $totalseconds = (int) round((float) ($seconds ?? 0));
        if ($totalseconds < 0) {
            $totalseconds = 0;
        }

        $hours = intdiv($totalseconds, HOURSECS);
        $minutes = intdiv($totalseconds % HOURSECS, MINSECS);
        $secs = $totalseconds % MINSECS;

        return sprintf('%02d:%02d:%02d', $hours, $minutes, $secs);
    }
}
