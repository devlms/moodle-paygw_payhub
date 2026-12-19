<?php
// This file is part of Moodle - https://moodle.org/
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
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

namespace paygw_payhub\local;

/**
 * The gateways the hub knows: where each one's code lives on GitHub, and the facts shown before it is installed.
 *
 * Releases are not listed here: the newest release, its zip and its SHA-256 come from GitHub (see releases), so
 * a new gateway release reaches every site without a new hub release. A new gateway still needs a hub release.
 *
 * @package    paygw_payhub
 * @copyright  2026 DevLMS <contact@devlms.com>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class catalogue {
    /** @var array[]|null For tests: entries instead of the built-in ones. */
    public static ?array $override = null;

    /** @var array[] gateway name => entry; title only when the name with a capital is not what people call it */
    private const ENTRIES = [
        'chargily' => [
            'region' => 'local',
            'countries' => ['DZ'],
            'currencies' => ['DZD'],
            'methods' => ['EDAHABIA', 'CIB'],
            'repo' => 'devlms/moodle-paygw_chargily',
            'guide' => 'https://devlms.com/payment-gateways/chargily-moodle/',
        ],
        'moyasar' => [
            'region' => 'local',
            'countries' => ['SA'],
            'currencies' => ['SAR'],
            'methods' => ['mada', 'Cards', 'Apple Pay', 'STC Pay'],
            'repo' => 'devlms/moodle-paygw_moyasar',
            'guide' => 'https://devlms.com/payment-gateways/moyasar-moodle/',
        ],
        'mpago' => [
            'title' => 'Mercado Pago',
            'region' => 'local',
            'countries' => ['AR', 'BR', 'CL', 'CO', 'MX', 'PE', 'UY'],
            'currencies' => ['ARS', 'BRL', 'CLP', 'COP', 'MXN', 'PEN', 'UYU'],
            'methods' => ['Cards', 'Mercado Pago'],
            'repo' => 'devlms/moodle-paygw_mpago',
            'guide' => 'https://devlms.com/payment-gateways/mercado-pago-moodle/',
        ],
        'polar' => [
            'region' => 'international',
            'countries' => ['Worldwide'],
            'currencies' => ['USD', 'EUR', 'GBP'],
            'methods' => ['Cards', 'Apple Pay', 'Google Pay'],
            'repo' => 'devlms/moodle-paygw_polar',
            'guide' => 'https://devlms.com/payment-gateways/polar-moodle/',
        ],
        'sofizpay' => [
            'region' => 'local',
            'countries' => ['DZ'],
            'currencies' => ['DZD'],
            'methods' => ['CIB', 'EDAHABIA'],
            'repo' => 'devlms/moodle-paygw_sofizpay',
            'guide' => 'https://devlms.com/payment-gateways/sofizpay-moodle/',
        ],
        'whop' => [
            'region' => 'international',
            'countries' => ['Worldwide'],
            'currencies' => ['USD', 'EUR', 'GBP'],
            'methods' => ['Cards', 'Apple Pay', 'Google Pay', 'PayPal'],
            'repo' => 'devlms/moodle-paygw_whop',
            'guide' => 'https://devlms.com/payment-gateways/whop-moodle/',
        ],
    ];

    /**
     * Every entry.
     *
     * @return array[]
     */
    public static function all(): array {
        return self::$override ?? self::ENTRIES;
    }

    /**
     * One entry.
     *
     * @param string $name
     * @return array|null
     */
    public static function get(string $name): ?array {
        return self::all()[$name] ?? null;
    }
}
