<?php

namespace App\Services;

use Symfony\Component\Process\Process;
use Symfony\Component\Process\Exception\ProcessFailedException;

class SystemUpdate
{
	public $gitUsername = 'romeldev';

	public $gitToken = 'glpat-Lq62WJePsB-Lu1_SsLuH';

	public function getOrigin()
	{
		$res = $this->gitExec('git remote get-url origin');
		if(!$res['success']) return null;

		$url = explode('https://', $res['data'])[1];
		return 'https://' . urlencode($this->gitUsername) . ':' . urlencode($this->gitToken) . '@'.$url;
	}

	public function update()
	{
		$origin = $this->getOrigin();

		$cmd = "git pull {$origin} masters";

		$res = $this->gitExec($cmd);

		dd('pull', $res);
	
	}

	public function checkForUpdates()
	{
		// $res = $this->gitExec('git remote get-url origin');
		// if(!$res['success']) return $res;
		// $originRepository = $res['data'];

		// $url = explode('https://', $originRepository)[1];
		// $cmdFetch = 'git fetch https://' . urlencode($this->gitUsername) . ':' . urlencode($this->gitToken) . '@'.$url;

		// $cmdFetch = 'git fetch https://romeldev:glpat-Lq62WJePsB-Lu1_SsLuH@gitlab.com/dev.hospitaljaen/pakamuros.git';
		// $res = $this->gitExec($cmdFetch);
		// if(!$res['success']) return $res;

		$res = $this->gitExec('git rev-parse HEAD');
		if(!$res['success']) return $res;
		$currentCommitHash = $res['data'];

		// obtener el historico de los ultimos 10 commits
		$res = $this->gitLogs(10);
		if(!$res['success']) return $res;
		$commits = $res['data'];

		$lastCommitHash = isset($commits[0])? $commits[0]['hash']: null;

		return [
			'updated' => $currentCommitHash == $lastCommitHash,
			'currentCommitHash' => $currentCommitHash,
			'lastCommitHash' => $lastCommitHash,
			'commits' => $commits
		];
	}

	public function gitLogs($limit=10, $origin = 'origin/master')
	{
		$output = null;

		$process = new Process(['git', 'log', "-{$limit}", $origin]);
        try {
            $process->mustRun();
            $output = $process->getOutput();
			$output = trim($output);
        } catch (ProcessFailedException $exception) {
			return [
				'success' => true,
				'error' => $exception->getMessage()
			];
        }

		$lines = explode("\n", trim($output));

		$items = [];
		
		foreach($lines as $line)
		{
			if (strpos($line, 'commit ') === 0) {
				$items[] = [
					'hash' => explode('commit', $line)[1],
				];
			}
		}

		return [
			'success' => true,
			'data' => $items
		];
	}

	public function gitExec($cmd)
	{
		$cmdArray = explode(' ', $cmd);
		$process = new Process($cmdArray);
		try {
			$process->mustRun();
			$output = $process->getOutput();
			$output = trim($output);
			return [
				'success' => true,
				'data' => $output
			];
		} catch (ProcessFailedException $exception) {
			return [
				'success' => true,
				'error' => $exception->getMessage()
			];
		}
	}
}
