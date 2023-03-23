<?php

declare(strict_types=1);

/*
 *
 *    ___       ___    ___     ______
 *   / _ \_  __/ _ \  / _ )___/_  __/
 *  / ___/ |/ / ___/ / _  / _ \/ /
 * /_/   |___/_/    /____/\___/_/
 *
 *
 */

namespace PixyBoi\Pathfinding\Path;

final class PathResult
{
	public function __construct(private string $diagnose = '', private string $failure = '', private ?BlockPath $path = null)
	{
	}

	public function getDiagnose(): string
	{
		return $this->diagnose;
	}

	public function setDiagnose(string $diagnose): void
	{
		$this->diagnose = $diagnose;
	}

	public function haveFailed(): bool
	{
		return '' !== $this->failure;
	}

	public function getFailure(): string
	{
		return $this->failure;
	}

	public function setFailure(string $failure): void
	{
		$this->failure = $failure;
	}

	public function getPath(): ?BlockPath
	{
		return $this->path;
	}

	public function setPath(?BlockPath $path): void
	{
		$this->path = $path;
	}
}
