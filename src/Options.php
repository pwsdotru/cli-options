<?php

declare(strict_types=1);

namespace CliOptions;

class Options
{
    public function __construct()
    {
    }

    /**
     * Add command line params to parser
     * @param string $options
     * @param string $help
     * @param array <string, mixed> $params
     * @return Options
     */
    public function add(string $options, string $help = "", array $params = []): self
    {
        return $this;
    }

    /**
     * Parse params from $arg. If $arg is null, then use global $ARGV
     * @param array <string, mixed> $arg
     * @return bool
     */
    public function parse(?array $arg = null): bool
    {
        return true;
    }

    public function help(): string
    {
        return "";
    }
}
