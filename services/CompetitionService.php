<?php
declare(strict_types=1);

class CompetitionService
{
    // Daftar 10 kategori lomba
    public static function getCategories(): array
    {
        return [
            [
                'index' => '01',
                'slug' => 'programming-hackathon',
                'name' => 'Programming & Hackathon',
                'icon' => 'code-2',
                'description' => 'Competitive programming marathons, algorithmic olympiads, and rapid 24–48 hour software hackathons across Indonesia.',
            ],
            [
                'index' => '02',
                'slug' => 'cyber-security-ctf',
                'name' => 'Cyber Security & CTF',
                'icon' => 'shield',
                'description' => 'Jeopardy and Attack-Defense Capture The Flag challenges testing cryptography, forensics, and network security.',
            ],
            [
                'index' => '03',
                'slug' => 'ui-ux-design',
                'name' => 'UI/UX Design',
                'icon' => 'layers',
                'description' => 'Human-centered product design, interactive prototyping, and digital accessibility challenges for modern interfaces.',
            ],
            [
                'index' => '04',
                'slug' => 'data-science',
                'name' => 'Data Science',
                'icon' => 'bar-chart-3',
                'description' => 'Predictive modeling, statistical analysis, and real-world dataset competitions for analytical problem solvers.',
            ],
            [
                'index' => '05',
                'slug' => 'artificial-intelligence',
                'name' => 'Artificial Intelligence',
                'icon' => 'cpu',
                'description' => 'Machine learning, computer vision, NLP, and generative AI engineering competitions driving next-gen intelligence.',
            ],
            [
                'index' => '06',
                'slug' => 'robotics-iot',
                'name' => 'Robotics & IoT',
                'icon' => 'bot',
                'description' => 'Autonomous robotics, embedded firmware engineering, and smart connected Internet of Things hardware prototypes.',
            ],
            [
                'index' => '07',
                'slug' => 'game-development',
                'name' => 'Game Development',
                'icon' => 'gamepad-2',
                'description' => 'National game jams, interactive storytelling, and indie game engineering showcases from concept to playable build.',
            ],
            [
                'index' => '08',
                'slug' => 'business-startup',
                'name' => 'Business & Startup',
                'icon' => 'briefcase',
                'description' => 'Tech startup pitch competitions, digital business case challenges, and scalable venture strategy tournaments.',
            ],
            [
                'index' => '09',
                'slug' => 'scientific-writing',
                'name' => 'Scientific Writing',
                'icon' => 'file-text',
                'description' => 'National scientific papers (LKTI), technology research essays, and academic innovation manuscripts.',
            ],
            [
                'index' => '10',
                'slug' => 'technology-innovation',
                'name' => 'Technology Innovation',
                'icon' => 'sparkles',
                'description' => 'Multidisciplinary engineering breakthroughs, sustainable smart-city tech, and applied digital product showcases.',
            ],
        ];
    }

    // Sumber data lomba (nanti ganti ke query database)
    public static function getAllCompetitions(): array
    {
        if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
            session_start();
        }

        unset($_SESSION['achievo_admin_competitions']);

        if (empty($_SESSION['achievo_competitions']) || !is_array($_SESSION['achievo_competitions'])) {
            return [];
        }

        return array_map([self::class, 'normalizeRow'], array_values($_SESSION['achievo_competitions']));
    }

    public static function getAllPreviewCompetitions(): array
    {
        return self::getAllCompetitions();
    }

    private static function normalizeRow(array $row): array
    {
        $title = trim((string) ($row['title'] ?? $row['name'] ?? ''));

        return [
            'id' => (int) ($row['id'] ?? 0),
            'slug' => trim((string) ($row['slug'] ?? '')),
            'title' => $title,
            'name' => $title,
            'category_slug' => trim((string) ($row['category_slug'] ?? '')),
            'category_name' => trim((string) ($row['category_name'] ?? '')),
            'format' => trim((string) ($row['format'] ?? '')),
            'fee' => trim((string) ($row['fee'] ?? '')),
            'fee_label' => trim((string) ($row['fee_label'] ?? '')),
            'team_size' => trim((string) ($row['team_size'] ?? '')),
            'prize' => trim((string) ($row['prize'] ?? '')),
            'poster' => trim((string) ($row['poster'] ?? '')),
            'source_url' => trim((string) ($row['source_url'] ?? '')),
            'published_at' => trim((string) ($row['published_at'] ?? '')),
            'updated_at' => trim((string) ($row['updated_at'] ?? '')),
        ];
    }

    public static function findById(int $id): ?array
    {
        if ($id <= 0) {
            return null;
        }

        foreach (self::getAllCompetitions() as $item) {
            if ((int) $item['id'] === $id) {
                return $item;
            }
        }

        return null;
    }

    public static function findBySlug(string $slug): ?array
    {
        if ($slug === '') {
            return null;
        }

        foreach (self::getAllCompetitions() as $item) {
            if ($item['slug'] === $slug) {
                return $item;
            }
        }

        return null;
    }

    public static function getCategoryBySlug(string $slug): ?array
    {
        foreach (self::getCategories() as $cat) {
            if ($cat['slug'] === $slug) {
                return $cat;
            }
        }
        return null;
    }

    public static function getCategoryCounts(): array
    {
        $counts = [];
        foreach (self::getAllCompetitions() as $item) {
            $slug = $item['category_slug'];
            $counts[$slug] = ($counts[$slug] ?? 0) + 1;
        }
        return $counts;
    }

    public static function getGroupedByCategory(): array
    {
        $grouped = [];
        foreach (self::getCategories() as $category) {
            $grouped[$category['slug']] = [];
        }
        foreach (self::getAllCompetitions() as $item) {
            $grouped[$item['category_slug']][] = $item;
        }
        return $grouped;
    }

    public static function getRelated(string $categorySlug, string $excludeSlug, int $limit = 4): array
    {
        $related = array_values(array_filter(
            self::getAllCompetitions(),
            static fn(array $item): bool => $item['category_slug'] === $categorySlug && $item['slug'] !== $excludeSlug
        ));

        return array_slice($related, 0, $limit);
    }

    public static function filter(array $params): array
    {
        $q = strtolower(trim($params['q'] ?? ''));
        $category = trim($params['category'] ?? '');
        $format = trim($params['format'] ?? '');
        $fee = trim($params['fee'] ?? '');
        $sort = trim($params['sort'] ?? 'latest');

        $results = array_values(array_filter(
            self::getAllCompetitions(),
            static function (array $item) use ($q, $category, $format, $fee): bool {
                if ($q !== '') {
                    $haystack = strtolower(
                        $item['title'] . ' ' .
                        $item['category_name'] . ' ' .
                        $item['format'] . ' ' .
                        $item['team_size'] . ' ' .
                        $item['prize']
                    );
                    if (!str_contains($haystack, $q)) {
                        return false;
                    }
                }

                if ($category !== '' && $item['category_slug'] !== $category) {
                    return false;
                }

                if ($format !== '' && strcasecmp($item['format'], $format) !== 0) {
                    return false;
                }

                if ($fee !== '' && strcasecmp($item['fee'], $fee) !== 0) {
                    return false;
                }

                return true;
            }
        ));

        if ($sort === 'az') {
            usort($results, static fn(array $a, array $b): int => strcasecmp($a['title'], $b['title']));
        } else {
            usort($results, static fn(array $a, array $b): int => (int) $b['id'] <=> (int) $a['id']);
        }

        return $results;
    }
}
