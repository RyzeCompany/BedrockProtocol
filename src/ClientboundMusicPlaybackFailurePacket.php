<?php
declare(strict_types=1);

namespace pocketmine\network\mcpe\protocol;

use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;
use pocketmine\network\mcpe\protocol\types\MusicPlaybackFailureEntry;

final class ClientboundMusicPlaybackFailurePacket extends DataPacket implements ClientboundPacket{
	public const NETWORK_ID = ProtocolInfo::CLIENTBOUND_MUSIC_PLAYBACK_FAILURE_PACKET;

	/** @var list<MusicPlaybackFailureEntry> */
	public array $failures = [];

	protected function decodePayload(ByteBufferReader $in, int $protocolId) : void{
		$count = VarInt::readUnsignedInt($in);
		if($count > 28){
			throw new PacketDecodeException("Invalid failures count");
		}
		$this->failures = [];
		for($i = 0; $i < $count; ++$i){
			$this->failures[] = MusicPlaybackFailureEntry::read($in);
		}
	}

	protected function encodePayload(ByteBufferWriter $out, int $protocolId) : void{
		if(count($this->failures) > 28){
			throw new \InvalidArgumentException("Invalid failures count");
		}
		VarInt::writeUnsignedInt($out, count($this->failures));
		foreach($this->failures as $entry){
			$entry->write($out);
		}
	}

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleClientboundMusicPlaybackFailure($this);
	}
}
